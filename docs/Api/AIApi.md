# ParInfinity\AIApi

Chat completions and speech to text. AI must be enabled for your account, and the API key needs the **ai** scope.  Libraries and tools made for OpenAI work with the base URL &#x60;https://api.par-infinity.com/api/v1/ai/openai&#x60; and your API key.  ## Charges Each request reserves an amount from your balance and settles it when the usage is known: &#x60;reserved&#x60;, then &#x60;charged&#x60;. A failed request is not charged.  ## Repeating a request Every &#x60;POST&#x60; needs an &#x60;Idempotency-Key&#x60; header of 8 to 128 characters, different for each new request. Sending the same request again with the same key returns the first request and does not run or charge it twice. The same key with different content answers &#x60;409&#x60;.  ## Errors In the errors of these endpoints &#x60;code&#x60; is a short text such as &#x60;model_denied&#x60;, and there is no &#x60;reason&#x60;. Errors of the API key, the allowed IPs and the rate limit have the usual form.

All URIs are relative to https://api.par-infinity.com/api/v1, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createChatCompletion()**](AIApi.md#createChatCompletion) | **POST** /ai/chat/completions/ | Chat completion |
| [**createOpenAIChatCompletion()**](AIApi.md#createOpenAIChatCompletion) | **POST** /ai/openai/chat/completions/ | Chat completion (OpenAI format) |
| [**createOpenAITranscription()**](AIApi.md#createOpenAITranscription) | **POST** /ai/openai/audio/transcriptions/ | Transcribe audio (OpenAI format) |
| [**createTranscription()**](AIApi.md#createTranscription) | **POST** /ai/audio/transcriptions/ | Transcribe audio |
| [**getAIModel()**](AIApi.md#getAIModel) | **GET** /ai/openai/models/{model_id}/ | Get a model (OpenAI format) |
| [**getAIRequest()**](AIApi.md#getAIRequest) | **GET** /ai/requests/{request_id}/ | Get an AI request |
| [**listAIModels()**](AIApi.md#listAIModels) | **GET** /ai/openai/models/ | List models (OpenAI format) |


## `createChatCompletion()`

```php
createChatCompletion($chat_completion_request, $idempotency_key): \ParInfinity\Model\AIRequest
```

Chat completion

Send a conversation to a model and get its answer. The answer is in `result`.  Tools are never run by us: when the model wants one, `result` has the tool call for you to run.  With `stream` = `true` the answer is a list of server-sent events: `data:` with a part of the answer, at the end `event: settlement` and `data: [DONE]`; `event: error` if it fails.  For a library made for OpenAI, use **Chat completion (OpenAI format)**.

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
$chat_completion_request = {"model":"your-model","messages":[{"role":"user","content":"Hello"}]}; // \ParInfinity\Model\ChatCompletionRequest
$idempotency_key = order-1042-summary; // string | Optional, 8 to 128 characters, different for each new request. A repeat with the same key gets the first answer and is charged once.

try {
    $result = $apiInstance->createChatCompletion($chat_completion_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AIApi->createChatCompletion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **chat_completion_request** | [**\ParInfinity\Model\ChatCompletionRequest**](../Model/ChatCompletionRequest.md)|  | |
| **idempotency_key** | **string**| Optional, 8 to 128 characters, different for each new request. A repeat with the same key gets the first answer and is charged once. | [optional] |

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

## `createOpenAIChatCompletion()`

```php
createOpenAIChatCompletion($open_ai_chat_request, $idempotency_key): \ParInfinity\Model\OpenAIChatResponse
```

Chat completion (OpenAI format)

The same service as **Chat completion**, with the request and answer of OpenAI, so that libraries and tools made for OpenAI work: set the base URL to `https://api.par-infinity.com/api/v1/ai/openai` and use your API key.  With `stream` = `true` the answer is a list of `data:` events with `chat.completion.chunk` objects, then `data: [DONE]`. Tools are never run by us: the answer has the tool call for you to run.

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
$open_ai_chat_request = {"model":"your-model","messages":[{"role":"user","content":"Hello"}]}; // \ParInfinity\Model\OpenAIChatRequest
$idempotency_key = order-1042-summary; // string | Optional, 8 to 128 characters, different for each new request. A repeat with the same key gets the first answer and is charged once.

try {
    $result = $apiInstance->createOpenAIChatCompletion($open_ai_chat_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AIApi->createOpenAIChatCompletion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **open_ai_chat_request** | [**\ParInfinity\Model\OpenAIChatRequest**](../Model/OpenAIChatRequest.md)|  | |
| **idempotency_key** | **string**| Optional, 8 to 128 characters, different for each new request. A repeat with the same key gets the first answer and is charged once. | [optional] |

### Return type

[**\ParInfinity\Model\OpenAIChatResponse**](../Model/OpenAIChatResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `text/event-stream`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createOpenAITranscription()`

```php
createOpenAITranscription($file, $model, $idempotency_key, $language, $prompt, $temperature, $response_format): \ParInfinity\Model\OpenAITranscription
```

Transcribe audio (OpenAI format)

Turn an audio file into text; the answer has the text. For long files, **Transcribe audio** can work in the background.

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
$file = '/path/to/file.txt'; // \SplFileObject | The audio file. Size and length are limited by your account.
$model = 'model_example'; // string
$idempotency_key = order-1042-summary; // string | Optional, 8 to 128 characters, different for each new request. A repeat with the same key gets the first answer and is charged once.
$language = 'language_example'; // string
$prompt = 'prompt_example'; // string
$temperature = 3.4; // float
$response_format = 'json'; // string

try {
    $result = $apiInstance->createOpenAITranscription($file, $model, $idempotency_key, $language, $prompt, $temperature, $response_format);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AIApi->createOpenAITranscription: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **file** | **\SplFileObject****\SplFileObject**| The audio file. Size and length are limited by your account. | |
| **model** | **string**|  | |
| **idempotency_key** | **string**| Optional, 8 to 128 characters, different for each new request. A repeat with the same key gets the first answer and is charged once. | [optional] |
| **language** | **string**|  | [optional] |
| **prompt** | **string**|  | [optional] |
| **temperature** | **float**|  | [optional] |
| **response_format** | **string**|  | [optional] [default to &#39;json&#39;] |

### Return type

[**\ParInfinity\Model\OpenAITranscription**](../Model/OpenAITranscription.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`, `text/plain`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTranscription()`

```php
createTranscription($file, $model, $idempotency_key, $extra_args, $async): \ParInfinity\Model\AIRequest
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
$file = '/path/to/file.txt'; // \SplFileObject | The audio file. Size and length are limited by your account.
$model = 'model_example'; // string | A model enabled for your account.
$idempotency_key = order-1042-summary; // string | Optional, 8 to 128 characters, different for each new request. A repeat with the same key gets the first answer and is charged once.
$extra_args = 'extra_args_example'; // string | Optional JSON text with `language`, `prompt` or `temperature`.
$async = 'true'; // string | `false`: wait for the result.

try {
    $result = $apiInstance->createTranscription($file, $model, $idempotency_key, $extra_args, $async);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AIApi->createTranscription: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **file** | **\SplFileObject****\SplFileObject**| The audio file. Size and length are limited by your account. | |
| **model** | **string**| A model enabled for your account. | |
| **idempotency_key** | **string**| Optional, 8 to 128 characters, different for each new request. A repeat with the same key gets the first answer and is charged once. | [optional] |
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

## `getAIModel()`

```php
getAIModel($model_id): \ParInfinity\Model\AIModel
```

Get a model (OpenAI format)

One model your account can use.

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
$model_id = 'model_id_example'; // string

try {
    $result = $apiInstance->getAIModel($model_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AIApi->getAIModel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **model_id** | **string**|  | |

### Return type

[**\ParInfinity\Model\AIModel**](../Model/AIModel.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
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

## `listAIModels()`

```php
listAIModels(): \ParInfinity\Model\AIModelList
```

List models (OpenAI format)

The models your account can use now.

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

try {
    $result = $apiInstance->listAIModels();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AIApi->listAIModels: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\AIModelList**](../Model/AIModelList.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
