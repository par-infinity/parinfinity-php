# ParInfinity\AIApi

Chat completions and speech to text. AI must be enabled for your account, and the API key needs the **ai** scope.  ## Charges Each request reserves an amount from your balance and settles it when the usage is known: &#x60;reserved&#x60;, then &#x60;charged&#x60;. A failed request is not charged.  ## Repeating a request Every &#x60;POST&#x60; needs an &#x60;Idempotency-Key&#x60; header of 8 to 128 characters, different for each new request. Sending the same request again with the same key returns the first request and does not run or charge it twice. The same key with different content answers &#x60;409&#x60;.  ## Errors In the errors of these endpoints &#x60;code&#x60; is a short text such as &#x60;model_denied&#x60;, and there is no &#x60;reason&#x60;. Errors of the API key, the allowed IPs and the rate limit have the usual form.

All URIs are relative to https://api.par-infinity.com/api/v1, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createChatCompletion()**](AIApi.md#createChatCompletion) | **POST** /ai/chat/completions/ | Chat completion |
| [**createTranscription()**](AIApi.md#createTranscription) | **POST** /ai/audio/transcriptions/ | Transcribe audio |
| [**getAIRequest()**](AIApi.md#getAIRequest) | **GET** /ai/requests/{request_id}/ | Get an AI request |


## `createChatCompletion()`

```php
createChatCompletion($idempotency_key, $chat_completion_request): \ParInfinity\Model\AIRequest
```

Chat completion

Send a conversation to a model and get its answer. The answer is in `result`.  Tools are never run by us: when the model wants one, `result` has the tool call for you to run. Streaming is not available: leave `stream` out.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\AIApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = order-1042-summary; // string | 8 to 128 characters, different for each new request.
$chat_completion_request = new \ParInfinity\Model\ChatCompletionRequest(); // \ParInfinity\Model\ChatCompletionRequest

try {
    $result = $apiInstance->createChatCompletion($idempotency_key, $chat_completion_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AIApi->createChatCompletion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| 8 to 128 characters, different for each new request. | |
| **chat_completion_request** | [**\ParInfinity\Model\ChatCompletionRequest**](../Model/ChatCompletionRequest.md)|  | |

### Return type

[**\ParInfinity\Model\AIRequest**](../Model/AIRequest.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTranscription()`

```php
createTranscription($idempotency_key, $file, $model, $extra_args, $async): \ParInfinity\Model\AIRequest
```

Transcribe audio

Turn an audio file into text. By default the file is queued and the answer is `202`: ask for the result with **Get an AI request**. With `async` = `false` the answer has the result.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\AIApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = order-1042-summary; // string | 8 to 128 characters, different for each new request.
$file = '/path/to/file.txt'; // \SplFileObject | The audio file. Size and length are limited by your account.
$model = 'model_example'; // string | A model enabled for your account.
$extra_args = 'extra_args_example'; // string | Optional JSON text with `language`, `prompt` or `temperature`.
$async = 'true'; // string | `false`: wait for the result.

try {
    $result = $apiInstance->createTranscription($idempotency_key, $file, $model, $extra_args, $async);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AIApi->createTranscription: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| 8 to 128 characters, different for each new request. | |
| **file** | **\SplFileObject****\SplFileObject**| The audio file. Size and length are limited by your account. | |
| **model** | **string**| A model enabled for your account. | |
| **extra_args** | **string**| Optional JSON text with &#x60;language&#x60;, &#x60;prompt&#x60; or &#x60;temperature&#x60;. | [optional] |
| **async** | **string**| &#x60;false&#x60;: wait for the result. | [optional] [default to &#39;true&#39;] |

### Return type

[**\ParInfinity\Model\AIRequest**](../Model/AIRequest.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAIRequest()`

```php
getAIRequest($request_id): \ParInfinity\Model\AIRequest
```

Get an AI request

The state, result, usage and charge of one of your AI requests.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\AIApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$request_id = 'request_id_example'; // string | `request_id` from the answer of the request

try {
    $result = $apiInstance->getAIRequest($request_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AIApi->getAIRequest: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **request_id** | **string**| &#x60;request_id&#x60; from the answer of the request | |

### Return type

[**\ParInfinity\Model\AIRequest**](../Model/AIRequest.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
