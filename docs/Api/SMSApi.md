# ParInfinity\SMSApi

Send SMS

All URIs are relative to https://api.par-infinity.com/api/v1, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**send3CX()**](SMSApi.md#send3CX) | **POST** /sms/3cx/ | 3CX SMS provider |
| [**sendSMS()**](SMSApi.md#sendSMS) | **POST** /sms/send/ | Send a SMS |
| [**sendSMSBatch()**](SMSApi.md#sendSMSBatch) | **POST** /sms/send/batch/ | Send Bulk SMS |
| [**smsStatus()**](SMSApi.md#smsStatus) | **GET** /sms/status/ | SMS Status |


## `send3CX()`

```php
send3CX($send3_cx_request): \ParInfinity\Model\Send3CXResponse
```

3CX SMS provider

The SMS provider URL for 3CX. In 3CX add an SMS provider of type \"generic\" with the URL `https://api.par-infinity.com/api/v1/sms/3cx/` and your API key as the Bearer token. 3CX then sends your users' outgoing SMS here. To send SMS from your own systems, use **Send a SMS** (`/sms/send`).  - `from` must be one of your numbers whose SMS forwarding is **Webhook → 3CX webhook URL**. That number's   incoming SMS go to the same 3CX URL. - The message goes out through your account's **2-way SMS account**; billing is that SMS account's. - Long text is sent as one concatenated SMS with one `id`: up to 765 GSM characters, or 335 when any character   is Unicode (UCS-2). Longer text is refused. MMS (`media_urls`, `subject`) is not supported. - Delivery reports (`message.sent`, `message.finalized`) are sent to the number's 3CX webhook URL.  **Setup** 1. In 3CX add an SMS provider of type \"generic\": URL `https://api.par-infinity.com/api/v1/sms/3cx/`, your API    key (with the `sms` scope) as the Bearer token. Copy the **webhook URL** 3CX shows for it. 2. In the portal open **Numbers**, edit the number's settings: **Send SMS to** = Webhook, target **3CX webhook    URL**, and paste that 3CX webhook URL (https). 3. In 3CX assign the number (E.164 with `+`, e.g. `+12025550100`) to the users or queues that send and receive SMS.  Numbers are always sent to 3CX as E.164 with `+`. 3CX keeps a separate chat per number format, so type destinations in 3CX with `+` (e.g. `+12025550123`) to keep replies in the same chat.  **Events POSTed to the 3CX webhook URL** (JSON, `User-Agent: telcos-webhook-sender/1`). `data.id` is stable, so a retried event has the same id. - `message.received`: an SMS received on the number (long SMS joined; `payload.parts` = number of parts). - `message.sent`: the operator accepted your message (`payload.to[0].status` = `sent`). - `message.finalized`: the final result, `payload.to[0].status` = `delivered`, `delivery_failed` (receipt   UNDELIV, EXPIRED, REJECTD, DELETED or UNKNOWN) or `sending_failed` (refused when it was submitted).   Intermediate receipts (ENROUTE, ACCEPTD) are not sent.  ```json {\"data\": {\"event_type\": \"message.received\", \"id\": \"5f0c…\", \"occurred_at\": \"2026-12-18T10:15:02.000Z\",   \"record_type\": \"event\",   \"payload\": {\"id\": \"0dedc2c0-…\", \"direction\": \"inbound\", \"type\": \"SMS\",     \"from\": {\"phone_number\": \"+12025550123\"}, \"to\": [{\"phone_number\": \"+12025550100\"}],     \"text\": \"Hello\", \"received_at\": \"2026-12-18T10:15:01.000Z\", \"parts\": 1}},  \"meta\": {}} ```

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\SMSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send3_cx_request = new \ParInfinity\Model\Send3CXRequest(); // \ParInfinity\Model\Send3CXRequest

try {
    $result = $apiInstance->send3CX($send3_cx_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SMSApi->send3CX: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **send3_cx_request** | [**\ParInfinity\Model\Send3CXRequest**](../Model/Send3CXRequest.md)|  | |

### Return type

[**\ParInfinity\Model\Send3CXResponse**](../Model/Send3CXResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendSMS()`

```php
sendSMS($sms_send): \ParInfinity\Model\SmsSendResponse
```

Send a SMS

Send an SMS to any number in the world.  **Encoding:** GSM 03.38 text is sent as is. Any other character (for example Arabic, Hindi or emoji) sends the whole message as Unicode (UCS-2), so a part holds fewer characters.  **Sender ID by country:** you can save a sender ID per country in the portal (**SMS → Sender IDs**). It is used when `from` is left out; if none is saved for the country of the number, the answer is `422`.  **Long messages:** a long message is delivered as one joined SMS and charged per part: over 160 GSM characters, each part holds 153; over 70 Unicode characters, each part holds 67. For a message longer than 159 characters `origination_message_id` is a list with one ID per joined SMS (each has up to 5 parts). If only some of them could be sent, the answer is an error with the IDs already sent in `origination_message_id`.  `pe_id` and `template_id` are optional. Send them together; they are passed to the operator with the message. PAR Infinity does not offer domestic SMS service in India.  **Delivery reports:** if the SMS account (`bind_name`) has an **HTTP DLR URL**, an `sms_status` event is POSTed there for this message: `sent` when the operator accepts it, then `delivered` or `failed`. `message_id` in the event is the `origination_message_id` of this response. Set the URL and its auth token on the SMS account (**HTTP DLR URL**, **HTTP DLR auth**). See **Webhooks → sms_status**.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\SMSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$sms_send = {"from":"12345","to":"12025550123","message":"This is a test message","bind_name":"bind1"}; // \ParInfinity\Model\SmsSend

try {
    $result = $apiInstance->sendSMS($sms_send);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SMSApi->sendSMS: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **sms_send** | [**\ParInfinity\Model\SmsSend**](../Model/SmsSend.md)|  | |

### Return type

[**\ParInfinity\Model\SmsSendResponse**](../Model/SmsSendResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendSMSBatch()`

```php
sendSMSBatch($sms_send_batch): \ParInfinity\Model\SmsSendResponseBatch
```

Send Bulk SMS

Send an SMS to multiple numbers. The messages are queued and sent at the SMS account's throughput; the response returns a `batch_id`.  **Sender ID by country:** you can save a sender ID per country in the portal (**SMS → Sender IDs**). Send `sender_by_country: true` to use them, with `from` for the other countries. Without `from`, every number needs a saved sender ID, else the answer is `422` and nothing is sent.  `pe_id` and `template_id` are optional. Send them together; they are sent with every message. PAR Infinity does not offer domestic SMS service in India.  **Delivery reports:** if the SMS account (`bind_name`) has an **HTTP DLR URL**, `sms_status` events are POSTed there with this `batch_id`, `campaign_name` and the number (`to`): one `sent` or `failed` per number when it is submitted, then `delivered` or `failed` for each message part (`part` of `parts`; a long message has one event per part). See **Webhooks → sms_status**.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\SMSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$sms_send_batch = {"from":"12345","phone_numbers":["12025550123","12025550124"],"message":"This is a test message","bind_name":"bind1","campaign_name":"Test Campaign"}; // \ParInfinity\Model\SmsSendBatch

try {
    $result = $apiInstance->sendSMSBatch($sms_send_batch);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SMSApi->sendSMSBatch: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **sms_send_batch** | [**\ParInfinity\Model\SmsSendBatch**](../Model/SmsSendBatch.md)|  | |

### Return type

[**\ParInfinity\Model\SmsSendResponseBatch**](../Model/SmsSendResponseBatch.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `smsStatus()`

```php
smsStatus($message_id, $date): \ParInfinity\Model\SmsStatusResponse
```

SMS Status

The delivery status of messages you sent, by the `origination_message_id` that `POST /sms/send` returned (a long message returns a list, one ID per joined SMS of up to 5 parts). Up to 10 IDs per request, all sent on the same UTC day given in `date`. IDs not found for your account on that day are listed in `not_found` (a message can take a few seconds to appear).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\SMSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$message_id = a1b2c3d4-e5f6-7890-abcd-ef1234567890; // string | One message ID, or up to 10 separated by commas.
$date = 06-12-2026; // string | The UTC day the message was sent, DD-MM-YYYY.

try {
    $result = $apiInstance->smsStatus($message_id, $date);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SMSApi->smsStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **message_id** | **string**| One message ID, or up to 10 separated by commas. | |
| **date** | **string**| The UTC day the message was sent, DD-MM-YYYY. | |

### Return type

[**\ParInfinity\Model\SmsStatusResponse**](../Model/SmsStatusResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
