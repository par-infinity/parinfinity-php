<?php

namespace ParInfinity;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/** All API areas with one API key (portal: System > API Keys). Handwritten; not changed by regenerating. */
class Client
{
    public const DEFAULT_HOST = 'https://api.par-infinity.com/api/v1';

    /** cURL errors raised before anything was sent: proxy, name, connection, TLS. */
    private const NOT_SENT = [5, 6, 7, 35, 60];

    /** GET paths for one item. The API answers an unknown ID with 200 and empty `data`. */
    private const SINGLE_ITEM = '~/(?:kyc/(?!types/|documents/)[^/]+'
        . '|inbound/(?:countries|destinations|packages|orders|numbers|trunks)/[^/]+'
        . '|whatsapp/(?:business|number|template|interactive)/[^/]+)/$~';

    public readonly Api\SMSApi $sms;
    public readonly Api\AccountApi $account;
    public readonly Api\NumbersApi $numbers;
    public readonly Api\VoiceApi $voice;
    public readonly Api\EmailApi $email;
    public readonly Api\WhatsAppApi $whatsapp;
    public readonly Api\RCSApi $rcs;
    public readonly Api\MediaApi $media;
    public readonly Api\FlowApi $flow;
    public readonly Api\AIApi $ai;

    private string $key;

    /**
     * @param float $timeout    seconds per request
     * @param int   $maxRetries retries after 429 only
     * @param int   $maxWait    longest wait for the rate limit in seconds; a longer one is raised as the 429
     */
    public function __construct(
        #[\SensitiveParameter] string $apiKey,
        string $host = self::DEFAULT_HOST,
        private float $timeout = 30.0,
        private int $maxRetries = 3,
        private int $maxWait = 60
    ) {
        $this->key = trim($apiKey);
        if ($this->key === '') {
            throw new \InvalidArgumentException('apiKey is required');
        }
        $url = parse_url($host);
        if (($url['scheme'] ?? '') !== 'https' && !in_array($url['host'] ?? '', ['localhost', '127.0.0.1', '[::1]'], true)) {
            throw new \InvalidArgumentException('host must start with https://, or the API key would be sent unencrypted');
        }
        $config = (new Configuration())
            ->setHost(rtrim($host, '/'))
            ->setApiKey('Authorization', $this->key)
            ->setUserAgent('parinfinity-php/0.2.1');
        $stack = HandlerStack::create();
        $stack->push(fn (callable $next) => fn (RequestInterface $r, array $o) => $this->handle($next, $r, $o), 'parinfinity');
        $http = new \GuzzleHttp\Client([
            'handler' => $stack,
            'timeout' => $timeout,
            'connect_timeout' => $timeout,
            'allow_redirects' => false,
        ]);
        $this->sms = new Api\SMSApi($http, $config);
        $this->account = new Api\AccountApi($http, $config);
        $this->numbers = new Api\NumbersApi($http, $config);
        $this->voice = new Api\VoiceApi($http, $config);
        $this->email = new Api\EmailApi($http, $config);
        $this->whatsapp = new Api\WhatsAppApi($http, $config);
        $this->rcs = new Api\RCSApi($http, $config);
        $this->media = new Api\MediaApi($http, $config);
        $this->flow = new Api\FlowApi($http, $config);
        $this->ai = new Api\AIApi($http, $config);
    }

    /** Send one SMS. $bindName is your SMS account; without $from the saved sender ID is used. */
    public function sendSms(string $to, string $message, string $bindName, ?string $from = null): Model\SmsSendResponse
    {
        $fields = ['to' => $to, 'message' => $message, 'bind_name' => $bindName];
        if ($from !== null) {
            $fields['from'] = $from;
        }
        return $this->sms->sendSMS(new Model\SmsSend($fields));
    }

    /** Balance, overdraft and currency of the account. */
    public function balance(): Model\Balance
    {
        return $this->account->clientBalance();
    }

    private function handle(callable $next, RequestInterface $request, array $options, int $attempt = 0)
    {
        if ($request->getMethod() !== 'GET') {
            // cURL repeats a request by itself when a reused connection turns out to be closed: use a new one.
            $options['curl'][CURLOPT_FRESH_CONNECT] = true;
        }
        if ($request->getBody()->isSeekable()) {
            $request->getBody()->rewind();
        }
        return $next($request, $options)->then(
            function (ResponseInterface $response) use ($next, $request, $options, $attempt) {
                // The API sends 429 before it processes anything, so a retry never repeats a send.
                if ($response->getStatusCode() === 429 && $attempt < $this->maxRetries) {
                    $reset = (int) $response->getHeaderLine('X-RateLimit-Reset');
                    $wait = $reset > 0 ? $reset : 2 ** $attempt;
                    if ($wait <= $this->maxWait) {
                        sleep($wait);
                        return $this->handle($next, $request, $options, $attempt + 1);
                    }
                }
                return $this->check($request, $response);
            },
            function ($reason) {
                if ($reason instanceof ConnectException || $reason instanceof RequestException) {
                    $errno = $reason->getHandlerContext()['errno'] ?? null;
                    if (in_array($errno, self::NOT_SENT, true)) {
                        throw new ConnectionFailed('Could not connect to the API: ' . $reason->getMessage(), 0, $reason);
                    }
                    throw new ResultUnknown('No complete answer from the API; the request may have been processed: ' . $reason->getMessage(), 0, $reason);
                }
                return Create::rejectionFor($reason);
            }
        );
    }

    private function check(RequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $content = (string) $response->getBody();
        $response->getBody()->rewind();
        // Not every answer is signed: refused keys and streamed recordings are not.
        $signature = strtolower(trim($response->getHeaderLine('X-Signature-SHA256')));
        if ($signature !== '' && !hash_equals(hash_hmac('sha256', $content, $this->key), $signature)) {
            throw new InvalidSignature('The response signature is wrong: the response was changed on the way.');
        }
        if ($request->getMethod() === 'GET' && $response->getStatusCode() === 200 && preg_match(self::SINGLE_ITEM, $request->getUri()->getPath())) {
            $answer = json_decode($content, true);
            if (is_array($answer) && array_key_exists('data', $answer) && !$answer['data']) {
                return new Response(404, ['Content-Type' => 'application/json'], '{"error":{"code":404,"message":"Not Found","reason":"No item has this ID"}}');
            }
        }
        if ($response->getStatusCode() >= 300 && $response->getStatusCode() < 400) {
            throw new ApiException('The API answered with a redirect', $response->getStatusCode(), $response->getHeaders(), $content);
        }
        return $response;
    }
}
