# PAR Infinity PHP SDK

For PHP 8.1 or newer.

[SDK page](https://par-infinity.com/developers/sdks/) | [API reference](https://par-infinity.com/developers/api/)

## Install

```bash
composer require parinfinity/sdk
```

## Use

```php
use ParInfinity\{ApiException, Client, ResultUnknown, Webhooks};

$client = new Client(getenv('PARINFINITY_API_KEY')); // portal: System > API Keys

$sent = $client->sendSms('12025550123', 'Hello', 'my-sms-account');
echo $sent->getOriginationMessageId(); // a list for messages over 159 characters

$orders = $client->numbers->inboundOrders(1, 50)->getData();
```

Areas: `sms`, `account`, `numbers`, `voice`, `email`, `whatsapp`, `rcs`, `media`, `flow`, `ai`.

Errors: `ApiException` (`getCode()`, `getResponseBody()`), `ConnectionFailed`, `ResultUnknown`, `InvalidSignature`.

Webhooks: `Webhooks::verify($secret, getallheaders(), file_get_contents('php://input'))`.

## Good to know

- **Errors after a timeout:** "result unknown" means the request was sent but no answer came. It may have been processed: check before repeating a send, a call or an order, or you can be charged twice. "Connection failed" means it was never sent, so trying again is safe.
- **Rate limit:** on 429 the SDK waits as long as the API says and tries again, up to 3 times. It repeats nothing else that was sent.
- **Unknown IDs** give a 404 error.
- **Response signatures** are checked automatically.
- **Webhooks** can arrive more than once: ignore an `event_id` you already processed.
- Keep the API key on your server, never in an app or web page.

`bind_name` / `bindName` is the name of your SMS account in the portal. Every method is described in [docs](docs).

## AI

- Do not set `stream`, and do not use the plain text format for transcriptions: the SDK reads JSON answers only. The call raises an error after the API did the work, so it can be charged. To stream, use a library made for OpenAI with the base URL `https://api.par-infinity.com/api/v1/ai/openai`.
- An answer can take longer than the usual 30 seconds: set `timeout` when you make the client.

## Changed in 0.2.0

- New: RCS messages, and the AI endpoints in the OpenAI format.
- `createTranscription` and `createChatCompletion` take the idempotency key after the other required values, because it is optional now. **Change your calls.**

## License

MIT, see [LICENSE](LICENSE).
