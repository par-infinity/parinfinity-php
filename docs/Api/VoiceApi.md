# ParInfinity\VoiceApi

Make and manage calls

All URIs are relative to https://api.par-infinity.com/api/v1, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**callRecordings()**](VoiceApi.md#callRecordings) | **GET** /call/recordings/ | List Call Recordings |
| [**getCallRecording()**](VoiceApi.md#getCallRecording) | **GET** /call/recording/{call_id}/ | Download a call recording |
| [**makeVoiceCall()**](VoiceApi.md#makeVoiceCall) | **POST** /voice/call/ | Make a Voice call |


## `callRecordings()`

```php
callRecordings($date, $page_number, $page_size): \ParInfinity\Model\ListCallRecordingsResponse
```

List Call Recordings

Your recorded calls of one UTC day, newest first (answered calls whose recording belongs to your account). Download one with `recording_path` (`GET /call/recording/{call_id}/?date=...`). A call that ended in the last few minutes may be listed before its file is ready (the download then answers \"Recording not ready yet\").

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$date = 06-12-2026; // string | UTC day, DD-MM-YYYY (default today).
$page_number = 1; // int
$page_size = 10; // int

try {
    $result = $apiInstance->callRecordings($date, $page_number, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->callRecordings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **date** | **string**| UTC day, DD-MM-YYYY (default today). | [optional] |
| **page_number** | **int**|  | [optional] [default to 1] |
| **page_size** | **int**|  | [optional] [default to 10] |

### Return type

[**\ParInfinity\Model\ListCallRecordingsResponse**](../Model/ListCallRecordingsResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCallRecording()`

```php
getCallRecording($call_id, $date): \SplFileObject
```

Download a call recording

Download the recording of one answered call on your PBX as an audio file, sent as an attachment. Recordings are MP3 (`audio/mpeg`) today, but the format may change: use the `Content-Type` header (and the file name's extension in `Content-Disposition`) to know the format. A successful answer always has an audio type (or `application/octet-stream`); errors are `application/json`.  `call_id` can be any of: - `call_id` from the `call_notification` webhook - `originate_call_id` returned by `POST /voice/call` - `call_id` from `GET /reports/voice`  The recording is uploaded a few seconds after the call ends. Until then (for up to 10 minutes after the call) the answer is `404` with the message `Recording not ready yet` and a `Retry-After` header (seconds): wait and try again. Only answered, recorded calls of your own account are found; every other case (no recording, not your call, removed after your recording retention period) answers `404` `Recording not found`.  Whether a call was recorded: `recording` in `GET /reports/voice` and in the `call_notification` hangup event.  Requires an API key with the `voice` scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$call_id = 7f00a920-7c0d-47c4-a0f7-d4bf45b7714f; // string | Letters, digits and `@ . _ : + -`, 6 to 128 characters. A trailing `.mp3` is ignored.
$date = 19-11-2026; // string | The call's start day (UTC), `DD-MM-YYYY`; that day and the day before are searched. Without it, the last 3 days are searched. Send it for older calls.

try {
    $result = $apiInstance->getCallRecording($call_id, $date);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->getCallRecording: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **call_id** | **string**| Letters, digits and &#x60;@ . _ : + -&#x60;, 6 to 128 characters. A trailing &#x60;.mp3&#x60; is ignored. | |
| **date** | **string**| The call&#39;s start day (UTC), &#x60;DD-MM-YYYY&#x60;; that day and the day before are searched. Without it, the last 3 days are searched. Send it for older calls. | [optional] |

### Return type

**\SplFileObject**

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `audio/mpeg`, `audio/wav`, `application/octet-stream`, `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `makeVoiceCall()`

```php
makeVoiceCall($make_voice_call_request): \ParInfinity\Model\PostVoiceCall
```

Make a Voice call

Start a voice call on any number in the world.  The response contains `originate_call_id`. It is also sent in the call's `call_notification` webhooks and can be used to download the recording with `GET /call/recording/{call_id}/`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$make_voice_call_request = new \ParInfinity\Model\MakeVoiceCallRequest(); // \ParInfinity\Model\MakeVoiceCallRequest

try {
    $result = $apiInstance->makeVoiceCall($make_voice_call_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->makeVoiceCall: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **make_voice_call_request** | [**\ParInfinity\Model\MakeVoiceCallRequest**](../Model/MakeVoiceCallRequest.md)|  | |

### Return type

[**\ParInfinity\Model\PostVoiceCall**](../Model/PostVoiceCall.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
