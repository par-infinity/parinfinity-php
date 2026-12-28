# ParInfinity\WhatsAppApi

Send WhatsApp messages and list your WhatsApp businesses, numbers, templates and interactive messages

All URIs are relative to https://api.par-infinity.com/api/v1, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**sendWhatsappMessage()**](WhatsAppApi.md#sendWhatsappMessage) | **POST** /whatsapp/send/ | Send a WhatsApp message |
| [**whatsappBusiness()**](WhatsAppApi.md#whatsappBusiness) | **GET** /whatsapp/business/{business_id}/ | Get a WhatsApp business |
| [**whatsappBusinesses()**](WhatsAppApi.md#whatsappBusinesses) | **GET** /whatsapp/business/ | List WhatsApp businesses |
| [**whatsappInteractive()**](WhatsAppApi.md#whatsappInteractive) | **GET** /whatsapp/interactive/{interactive_id}/ | Get an interactive message |
| [**whatsappInteractives()**](WhatsAppApi.md#whatsappInteractives) | **GET** /whatsapp/interactives/ | List interactive messages |
| [**whatsappMessageStatus()**](WhatsAppApi.md#whatsappMessageStatus) | **GET** /whatsapp/status/ | Get the status of a WhatsApp message |
| [**whatsappNumber()**](WhatsAppApi.md#whatsappNumber) | **GET** /whatsapp/number/{number_id}/ | Get a WhatsApp number |
| [**whatsappNumbers()**](WhatsAppApi.md#whatsappNumbers) | **GET** /whatsapp/numbers/ | List WhatsApp numbers |
| [**whatsappTemplate()**](WhatsAppApi.md#whatsappTemplate) | **GET** /whatsapp/template/{template_id}/ | Get a WhatsApp template |
| [**whatsappTemplates()**](WhatsAppApi.md#whatsappTemplates) | **GET** /whatsapp/templates/ | List WhatsApp templates |


## `sendWhatsappMessage()`

```php
sendWhatsappMessage($send_whatsapp_message_request): \ParInfinity\Model\SendWhatsappMessageResponse
```

Send a WhatsApp message

Send one WhatsApp message from one of your WhatsApp numbers. The API key needs the **whatsapp** scope, and your main KYC must be completed.  What to send depends on `message_type`:  - `text`: `message`, and optionally `preview_url`. - `location`: `longitude` and `latitude`, and optionally `location_name` and `location_address`. - `image`, `video`, `document`, `audio`, `sticker`: `media_id` or `link`, and for a document optionally `filename`. - `template`: `template_id`, and what the template needs: `header_variable` (text header with a variable), `media_id` or `link` (image, video or document header) and optionally `filename` (document), `longitude` and `latitude` and optionally `location_name` and `location_address` (location header), `body_variables`, `url_variable` (button link with a variable). - `interactive`: `interactive_id`.  The answer is `200` also when WhatsApp refused the message: check `status` (`sent` or `failed`). A number that opted out of your WhatsApp messages, a country blocked in your WhatsApp rates, an account without active WhatsApp and a reached spending limit answer `403`. An unknown `from` number answers `405`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\WhatsAppApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_whatsapp_message_request = {"message_type":"text","from":"15551234567","to":"12025550123","message":"Hello"}; // \ParInfinity\Model\SendWhatsappMessageRequest

try {
    $result = $apiInstance->sendWhatsappMessage($send_whatsapp_message_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppApi->sendWhatsappMessage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **send_whatsapp_message_request** | [**\ParInfinity\Model\SendWhatsappMessageRequest**](../Model/SendWhatsappMessageRequest.md)|  | |

### Return type

[**\ParInfinity\Model\SendWhatsappMessageResponse**](../Model/SendWhatsappMessageResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `whatsappBusiness()`

```php
whatsappBusiness($business_id): \ParInfinity\Model\ListWhatsappBusinessesResponse
```

Get a WhatsApp business

Returns one WhatsApp Business account, as a list with one entry. An unknown ID answers `200` with an empty `data` list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\WhatsAppApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$business_id = 'business_id_example'; // string | `business_id` from **List WhatsApp businesses**

try {
    $result = $apiInstance->whatsappBusiness($business_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppApi->whatsappBusiness: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **business_id** | **string**| &#x60;business_id&#x60; from **List WhatsApp businesses** | |

### Return type

[**\ParInfinity\Model\ListWhatsappBusinessesResponse**](../Model/ListWhatsappBusinessesResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `whatsappBusinesses()`

```php
whatsappBusinesses(): \ParInfinity\Model\ListWhatsappBusinessesResponse
```

List WhatsApp businesses

Returns your WhatsApp Business accounts. The API key needs the **whatsapp** scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\WhatsAppApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->whatsappBusinesses();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppApi->whatsappBusinesses: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\ListWhatsappBusinessesResponse**](../Model/ListWhatsappBusinessesResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `whatsappInteractive()`

```php
whatsappInteractive($interactive_id): \ParInfinity\Model\GetWhatsappInteractiveResponse
```

Get an interactive message

Returns one interactive message with its content (`interactive`), as a list with one entry. An unknown ID answers `200` with an empty `data` list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\WhatsAppApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$interactive_id = 'interactive_id_example'; // string | `interactive_id` from **List interactive messages**

try {
    $result = $apiInstance->whatsappInteractive($interactive_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppApi->whatsappInteractive: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **interactive_id** | **string**| &#x60;interactive_id&#x60; from **List interactive messages** | |

### Return type

[**\ParInfinity\Model\GetWhatsappInteractiveResponse**](../Model/GetWhatsappInteractiveResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `whatsappInteractives()`

```php
whatsappInteractives(): \ParInfinity\Model\ListWhatsappInteractivesResponse
```

List interactive messages

Returns your saved interactive messages, without their content. The API key needs the **whatsapp** scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\WhatsAppApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->whatsappInteractives();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppApi->whatsappInteractives: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\ListWhatsappInteractivesResponse**](../Model/ListWhatsappInteractivesResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `whatsappMessageStatus()`

```php
whatsappMessageStatus($message_id): \ParInfinity\Model\GetWhatsappMessageStatusResponse
```

Get the status of a WhatsApp message

Returns one message, as a list with one entry. The API key needs the **whatsapp** or the **sms** scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\WhatsAppApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$message_id = 0b7f2c3e-6a41-4c2d-9d55-2f1e8a7b9c10; // string | `id` or `wa_id` from **Send a WhatsApp message**

try {
    $result = $apiInstance->whatsappMessageStatus($message_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppApi->whatsappMessageStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **message_id** | **string**| &#x60;id&#x60; or &#x60;wa_id&#x60; from **Send a WhatsApp message** | |

### Return type

[**\ParInfinity\Model\GetWhatsappMessageStatusResponse**](../Model/GetWhatsappMessageStatusResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `whatsappNumber()`

```php
whatsappNumber($number_id): \ParInfinity\Model\ListWhatsappNumbersResponse
```

Get a WhatsApp number

Returns one WhatsApp number, as a list with one entry. An unknown ID answers `200` with an empty `data` list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\WhatsAppApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$number_id = 'number_id_example'; // string | `phone_number_id` from **List WhatsApp numbers**

try {
    $result = $apiInstance->whatsappNumber($number_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppApi->whatsappNumber: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **number_id** | **string**| &#x60;phone_number_id&#x60; from **List WhatsApp numbers** | |

### Return type

[**\ParInfinity\Model\ListWhatsappNumbersResponse**](../Model/ListWhatsappNumbersResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `whatsappNumbers()`

```php
whatsappNumbers(): \ParInfinity\Model\ListWhatsappNumbersResponse
```

List WhatsApp numbers

Returns your WhatsApp numbers. The API key needs the **whatsapp** scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\WhatsAppApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->whatsappNumbers();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppApi->whatsappNumbers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\ListWhatsappNumbersResponse**](../Model/ListWhatsappNumbersResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `whatsappTemplate()`

```php
whatsappTemplate($template_id): \ParInfinity\Model\GetWhatsappTemplateResponse
```

Get a WhatsApp template

Returns one template with its content (`components`), as a list with one entry. An unknown ID answers `200` with an empty `data` list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\WhatsAppApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$template_id = 'template_id_example'; // string | `template_id` from **List WhatsApp templates**

try {
    $result = $apiInstance->whatsappTemplate($template_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppApi->whatsappTemplate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **template_id** | **string**| &#x60;template_id&#x60; from **List WhatsApp templates** | |

### Return type

[**\ParInfinity\Model\GetWhatsappTemplateResponse**](../Model/GetWhatsappTemplateResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `whatsappTemplates()`

```php
whatsappTemplates(): \ParInfinity\Model\ListWhatsappTemplatesResponse
```

List WhatsApp templates

Returns your WhatsApp message templates, without their content. The API key needs the **whatsapp** scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\WhatsAppApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->whatsappTemplates();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppApi->whatsappTemplates: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\ListWhatsappTemplatesResponse**](../Model/ListWhatsappTemplatesResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
