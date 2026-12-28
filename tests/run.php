<?php

require __DIR__ . '/../vendor/autoload.php';

use ParInfinity\{ApiException, Client, ConnectionFailed, InvalidSignature, Model, ObjectSerializer, ResultUnknown, Webhooks};

error_reporting(E_ALL & ~E_DEPRECATED);
set_error_handler(function ($no, $message, $file, $line) { if (error_reporting() & $no) throw new ErrorException($message, 0, $no, $file, $line); });
define('API', getenv('FAKE_API') ?: 'http://127.0.0.1:8099');
define('RUN', 'php' . hrtime(true));
$passed = $failed = 0;
function test(string $name, callable $f): void
{
    global $passed, $failed;
    try { $f(); $passed++; } catch (Throwable $e) { $failed++; echo "FAIL $name: ", get_class($e), ' ', substr($e->getMessage(), 0, 400), ' ', basename($e->getFile()), ':', $e->getLine(), "\n"; }
}
function same($want, $got): void { if ($want !== $got) throw new Exception('want ' . json_encode($want) . ' got ' . json_encode($got)); }
function fails(string $class, callable $f, ?int $code = null): Throwable
{
    try { $f(); } catch (Throwable $e) { if (!$e instanceof $class || ($code !== null && $e->getCode() !== $code)) throw $e; return $e; }
    throw new Exception("no $class");
}
function make(string $scenario, ...$o): Client { return new Client('test-key', API . '/' . RUN . "/$scenario/api/v1", ...$o); }
function calls(string $scenario): array { return json_decode(file_get_contents(API . '/' . RUN . "/$scenario/_calls"), true); }
$send = fn (Client $c) => $c->sendSms('12025550123', 'Hi', 'b', '12345');

test('send, then a dead reused connection', function () use ($send) {
    $c = make('reused-drop');
    $sent = $send($c); same('ok', $sent->getStatus()); same('acba1293an', $sent->getOriginationMessageId());
    fails(ResultUnknown::class, fn () => $send($c));
    $got = calls('reused-drop'); same(2, count($got));
    same(['POST', '/api/v1/sms/send/', 'test-key', 'parinfinity-php/0.2.1'], [$got[0]['method'], $got[0]['path'], $got[0]['auth'], $got[0]['agent']]);
    same(['bind_name' => 'b', 'from' => '12345', 'message' => 'Hi', 'to' => '12025550123'], (function ($b) { ksort($b); return $b; })(json_decode($got[0]['body'], true)));
});
$ops = json_decode(file_get_contents(API . '/_ops'));
same(61, count($ops));
$ok = make('ok');
$areas = [$ok->sms, $ok->account, $ok->numbers, $ok->voice, $ok->email, $ok->whatsapp, $ok->rcs, $ok->media, $ok->flow, $ok->ai];
$low = fn ($s) => strtolower(str_replace(['_', '-'], '', $s));
foreach ($ops as $op) test($op->id, function () use ($op, $areas, $low) {
    foreach ($areas as $area) if (method_exists($area, $op->id)) break;
    if (!method_exists($area, $op->id)) throw new Exception('no SDK method');
    $values = [];
    foreach ($op->params as $p) $values[$low($p->name)] = $p->value;
    foreach ($op->form ?? [] as $f) {
        if ($f->file) { $path = tempnam(sys_get_temp_dir(), 'sdk'); file_put_contents($path, 'file-content'); $values[$low($f->name)] = new SplFileObject($path); } else $values[$low($f->name)] = $f->value;
    }
    $args = [];
    foreach ((new ReflectionMethod($area, $op->id))->getParameters() as $p) {
        if ($p->isOptional()) continue;
        $args[$p->name] = array_key_exists($low($p->name), $values) ? $values[$low($p->name)]
            : ($op->schema === 'ExecuteFlowRequest' ? (array) $op->body : ObjectSerializer::deserialize($op->body, '\ParInfinity\Model\\' . ucfirst($op->schema)));
    }
    // Reading a request from JSON sets some missing fields to null: make it with "new", as in real use.
    $args = array_map(fn ($a) => $a instanceof Model\ModelInterface
        ? new $a(array_filter(array_combine($k = array_keys($a::attributeMap()), array_map(fn ($f) => $a[$f], $k)), fn ($v) => $v !== null)) : $a, $args);
    $r = $area->{$op->id}(...$args);
    if ($r === null || $r instanceof Model\ErrorResponse) throw new Exception('no result: ' . json_encode($r));
});
test('429', function () use ($send) {
    same('ok', $send(make('limited'))->getStatus()); same(2, count(calls('limited')));
    fails(ApiException::class, fn () => $send(make('limited-always', maxRetries: 1)), 429); same(2, count(calls('limited-always')));
    fails(ApiException::class, fn () => $send(make('limited-long')), 429); same(1, count(calls('limited-long')));
});
test('an upload is repeated whole after 429', function () {
    $path = tempnam(sys_get_temp_dir(), 'sdk'); file_put_contents($path, 'file-content');
    $c = new Client('test-key', API . '/' . RUN . 'u/limited/api/v1');
    $c->ai->createTranscription(new SplFileObject($path), 'your-model', 'order-1042-summary');
});
foreach (['slow', 'drop'] as $s) test("never repeats: $s", function () use ($s, $send) {
    fails(ResultUnknown::class, fn () => $send(make($s, timeout: 0.7))); same(1, count(calls($s)));
});
test('errors', function () use ($send) {
    fails(ApiException::class, fn () => $send(make('e500')), 500); same(1, count(calls('e500')));
    $e = fails(ApiException::class, fn () => make('e401')->balance(), 401);
    same('Invalid token', json_decode($e->getResponseBody())->error->reason); same(false, str_contains((string) $e, 'test-key'));
    fails(InvalidSignature::class, fn () => make('bad-signature')->balance());
    fails(ApiException::class, fn () => make('redirect')->balance(), 302); same([], calls('stolen'));
    fails(ConnectionFailed::class, fn () => (new Client('k', 'http://127.0.0.1:1'))->balance());
    fails(InvalidArgumentException::class, fn () => new Client(' '));
    fails(InvalidArgumentException::class, fn () => new Client('k', 'http://api.par-infinity.com/api/v1'));
});
test('not found', function () {
    $c = make('empty');
    fails(ApiException::class, fn () => $c->numbers->inboundOrder('x'), 404); fails(ApiException::class, fn () => $c->whatsapp->whatsappTemplate('x'), 404);
    same([], $c->numbers->inboundOrders()->getData()); same([], $c->account->kycTypes()->getData());
});
test('trunk update', function () {
    $n = make('update')->numbers;
    $n->inboundTrunkUpdate('t', new Model\UpdateInboundTrunkRequest(['label' => 'New']));
    $n->inboundTrunkUpdate('t', new Model\UpdateInboundTrunkRequest(['strip' => 0, 'prefix' => '']));
    same([['label' => 'New'], ['strip' => 0, 'prefix' => '']], array_map(fn ($c) => json_decode($c['body'], true), calls('update')));
});
test('chat: text, images and AI errors', function () {
    $chat = fn (string $s, $content, array $more = []) => make($s)->ai->createOpenAIChatCompletion(new Model\OpenAIChatRequest(['model' => 'm', 'messages' => [new Model\ChatMessage(['role' => 'user', 'content' => $content])]] + $more));
    $parts = json_decode('[{"type": "text", "text": "What is this?"}, {"type": "image_url", "image_url": {"url": "https://example.com/a.png"}}]', true);
    $chat('chat', 'Hello'); $chat('chat', $parts);
    $chat('chat', [new Model\ChatContentPart(['type' => 'text', 'text' => 'What is this?']), new Model\ChatContentPart(['type' => 'image_url', 'image_url' => new Model\ChatContentPartImageUrl(['url' => 'https://example.com/a.png'])])]);
    same(['Hello', $parts, $parts], array_map(fn ($c) => json_decode($c['body'], true)['messages'][0]['content'], calls('chat')));
    same('This model does not exist', json_decode(fails(ApiException::class, fn () => $chat('ai-error', 'Hello'), 404)->getResponseBody())->error->message);
    // The README says that these do not work. When this fails, they do: change the README.
    $q = ['model' => 'm', 'stream' => true, 'messages' => [new Model\ChatMessage(['role' => 'user', 'content' => 'Hello'])]];
    fails(ApiException::class, fn () => make('stream')->ai->createOpenAIChatCompletion(new Model\OpenAIChatRequest($q)));
    fails(ApiException::class, fn () => make('stream')->ai->createChatCompletion(new Model\ChatCompletionRequest($q)));
    $path = tempnam(sys_get_temp_dir(), 'sdk'); file_put_contents($path, 'x');
    fails(ApiException::class, fn () => make('text')->ai->createOpenAITranscription(new SplFileObject($path), 'm', response_format: 'text'));
});
test('recording', function () {
    $f = make('recording')->voice->getCallRecording('call-123'); same("ID3\x00\xff\r\n", file_get_contents($f->getPathname()) ) ;
});
test('webhook', function () {
    $body = '{"event_id":"1"}'; $h = fn ($ts) => ['x-webhook-timestamp' => (string) $ts, 'X-Webhook-Signature' => 'sha256=' . hash_hmac('sha256', "$ts.$body", 's')];
    same([true, false, false, false, false], [Webhooks::verify('s', $h(time()), $body), Webhooks::verify('x', $h(time()), $body), Webhooks::verify('s', $h(time()), "$body "), Webhooks::verify('s', $h(time() - 400), $body), Webhooks::verify('s', [], $body)]);
});
echo "$passed passed, $failed failed\n";
exit($failed ? 1 : 0);
