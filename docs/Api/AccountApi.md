# ParInfinity\AccountApi

Manage Account Information

All URIs are relative to https://api.par-infinity.com/api/v1, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**clientBalance()**](AccountApi.md#clientBalance) | **GET** /balance/ | Get Balance |
| [**clientKYC()**](AccountApi.md#clientKYC) | **GET** /kyc/{kyc_id}/ | Get KYC |
| [**clientKYCs()**](AccountApi.md#clientKYCs) | **GET** /kyc/ | Get KYC&#39;s |
| [**clientKYCsPost()**](AccountApi.md#clientKYCsPost) | **POST** /kyc/ | Create KYC |
| [**clientKycDocuments()**](AccountApi.md#clientKycDocuments) | **POST** /kyc/documents/ | Attach Document |
| [**kycTypes()**](AccountApi.md#kycTypes) | **GET** /kyc/types/ | Get KYC Types |
| [**smsReports()**](AccountApi.md#smsReports) | **GET** /reports/sms/ | Get SMS Reports |
| [**voiceReports()**](AccountApi.md#voiceReports) | **GET** /reports/voice/ | Get Voice Reports |


## `clientBalance()`

```php
clientBalance(): \ParInfinity\Model\Balance
```

Get Balance

Get your current balance

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\AccountApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->clientBalance();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountApi->clientBalance: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\Balance**](../Model/Balance.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `clientKYC()`

```php
clientKYC($kyc_id): \ParInfinity\Model\GetClientKYC
```

Get KYC

Returns KYC information for particular KYC. An unknown ID answers `200` with an empty `data` object.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\AccountApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$kyc_id = 'kyc_id_example'; // string | Unique ID of the KYC

try {
    $result = $apiInstance->clientKYC($kyc_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountApi->clientKYC: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **kyc_id** | **string**| Unique ID of the KYC | |

### Return type

[**\ParInfinity\Model\GetClientKYC**](../Model/GetClientKYC.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `clientKYCs()`

```php
clientKYCs($page_number, $page_size): \ParInfinity\Model\GetClientKYCs
```

Get KYC's

Returns a list of KYC's

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\AccountApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$page_number = 1; // int | Page number, starting at 1
$page_size = 10; // int | Items per page

try {
    $result = $apiInstance->clientKYCs($page_number, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountApi->clientKYCs: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page_number** | **int**| Page number, starting at 1 | [optional] [default to 1] |
| **page_size** | **int**| Items per page | [optional] [default to 10] |

### Return type

[**\ParInfinity\Model\GetClientKYCs**](../Model/GetClientKYCs.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `clientKYCsPost()`

```php
clientKYCsPost($create_kyc_request): \ParInfinity\Model\CreateKYCResponse
```

Create KYC

Create a new KYC. The fields needed depend on `kyc_type`. Countries are country names, as in the portal's lists. A missing or wrong field answers `403` with the reason.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\AccountApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_kyc_request = new \ParInfinity\Model\CreateKYCRequest(); // \ParInfinity\Model\CreateKYCRequest

try {
    $result = $apiInstance->clientKYCsPost($create_kyc_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountApi->clientKYCsPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_kyc_request** | [**\ParInfinity\Model\CreateKYCRequest**](../Model/CreateKYCRequest.md)|  | |

### Return type

[**\ParInfinity\Model\CreateKYCResponse**](../Model/CreateKYCResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `clientKycDocuments()`

```php
clientKycDocuments($media_file, $media_name, $kyc_id, $kyc_doc_type): \ParInfinity\Model\UploadKYCDocumentResponse
```

Attach Document

Attach KYC documents to the KYC record

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\AccountApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$media_file = '/path/to/file.txt'; // \SplFileObject
$media_name = 'media_name_example'; // string
$kyc_id = 'kyc_id_example'; // string
$kyc_doc_type = 'kyc_doc_type_example'; // string

try {
    $result = $apiInstance->clientKycDocuments($media_file, $media_name, $kyc_id, $kyc_doc_type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountApi->clientKycDocuments: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **media_file** | **\SplFileObject****\SplFileObject**|  | |
| **media_name** | **string**|  | |
| **kyc_id** | **string**|  | |
| **kyc_doc_type** | **string**|  | |

### Return type

[**\ParInfinity\Model\UploadKYCDocumentResponse**](../Model/UploadKYCDocumentResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `kycTypes()`

```php
kycTypes(): \ParInfinity\Model\GetKycTypes
```

Get KYC Types

Returns list of KYC Types Available

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\AccountApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->kycTypes();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountApi->kycTypes: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\GetKycTypes**](../Model/GetKycTypes.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `smsReports()`

```php
smsReports($page_number, $page_size, $sort, $start_date, $end_date, $country_code, $source, $destination, $direction): \ParInfinity\Model\GetSMSReports
```

Get SMS Reports

Get SMS EDR

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\AccountApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$page_number = 1; // int | Page number, starting at 1
$page_size = 10; // int | Items per page
$sort = country_code,destination; // string | One or more of `country_code`, `source`, `destination` and `direction`, separated by commas. A `-` before a field sorts descending.
$start_date = 01-01-2026; // string | First UTC day, DD-MM-YYYY. Default: 30 days before `end_date`.
$end_date = 01-01-2026; // string | Last UTC day, DD-MM-YYYY. Default: today.
$country_code = 1; // string | Filter by Country Code
$source = Test; // string | Filter by Source Address
$destination = 15559281231; // string | Filter by Destination
$direction = 'direction_example'; // string | Filter by Direction

try {
    $result = $apiInstance->smsReports($page_number, $page_size, $sort, $start_date, $end_date, $country_code, $source, $destination, $direction);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountApi->smsReports: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page_number** | **int**| Page number, starting at 1 | [optional] [default to 1] |
| **page_size** | **int**| Items per page | [optional] [default to 10] |
| **sort** | **string**| One or more of &#x60;country_code&#x60;, &#x60;source&#x60;, &#x60;destination&#x60; and &#x60;direction&#x60;, separated by commas. A &#x60;-&#x60; before a field sorts descending. | [optional] |
| **start_date** | **string**| First UTC day, DD-MM-YYYY. Default: 30 days before &#x60;end_date&#x60;. | [optional] |
| **end_date** | **string**| Last UTC day, DD-MM-YYYY. Default: today. | [optional] |
| **country_code** | **string**| Filter by Country Code | [optional] |
| **source** | **string**| Filter by Source Address | [optional] |
| **destination** | **string**| Filter by Destination | [optional] |
| **direction** | **string**| Filter by Direction | [optional] |

### Return type

[**\ParInfinity\Model\GetSMSReports**](../Model/GetSMSReports.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `voiceReports()`

```php
voiceReports($start_date, $end_date, $page_number, $page_size, $page, $limit, $start, $end, $country_code, $source, $destination, $direction, $source_ip, $caller, $callee, $call_direction): \ParInfinity\Model\GetVoiceReports
```

Get Voice Reports

Get a newest-first page of voice CDRs from the current or legacy report backend. `start_date` and `end_date` are inclusive and may span at most 31 days. A response contains at most 100 entries. Legacy parameter aliases remain accepted for backward compatibility.  Each call has `call_id` and `recording` (`true` if the call was recorded); download a recording with `GET /call/recording/{call_id}/`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\AccountApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$start_date = 01-01-2026; // string | Inclusive UTC start date.
$end_date = 31-01-2026; // string | Inclusive UTC end date; the range cannot exceed 31 days.
$page_number = 1; // int | Page number, starting at 1
$page_size = 10; // int | Items per page
$page = 56; // int | Backward-compatible alias of `page_number`.
$limit = 56; // int | Backward-compatible alias of `page_size`.
$start = 'start_example'; // string | Backward-compatible alias of `start_date`.
$end = 'end_example'; // string | Backward-compatible alias of `end_date`.
$country_code = 1; // string | Filter by called-number country or area code.
$source = 441111111111; // string | Filter by caller number. Current reports use an exact match; legacy reports use a contains match.
$destination = 15559281231; // string | Filter by called number. Current reports use an exact match; legacy reports use a contains match.
$direction = 'direction_example'; // string | Filter by Direction
$source_ip = 192.0.2.10; // string | Filter by caller IP. This filter applies to legacy reports only.
$caller = 'caller_example'; // string | Backward-compatible alias of `source`.
$callee = 'callee_example'; // string | Backward-compatible alias of `destination`.
$call_direction = 'call_direction_example'; // string | Backward-compatible alias of `direction`.

try {
    $result = $apiInstance->voiceReports($start_date, $end_date, $page_number, $page_size, $page, $limit, $start, $end, $country_code, $source, $destination, $direction, $source_ip, $caller, $callee, $call_direction);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountApi->voiceReports: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **start_date** | **string**| Inclusive UTC start date. | |
| **end_date** | **string**| Inclusive UTC end date; the range cannot exceed 31 days. | |
| **page_number** | **int**| Page number, starting at 1 | [optional] [default to 1] |
| **page_size** | **int**| Items per page | [optional] [default to 10] |
| **page** | **int**| Backward-compatible alias of &#x60;page_number&#x60;. | [optional] |
| **limit** | **int**| Backward-compatible alias of &#x60;page_size&#x60;. | [optional] |
| **start** | **string**| Backward-compatible alias of &#x60;start_date&#x60;. | [optional] |
| **end** | **string**| Backward-compatible alias of &#x60;end_date&#x60;. | [optional] |
| **country_code** | **string**| Filter by called-number country or area code. | [optional] |
| **source** | **string**| Filter by caller number. Current reports use an exact match; legacy reports use a contains match. | [optional] |
| **destination** | **string**| Filter by called number. Current reports use an exact match; legacy reports use a contains match. | [optional] |
| **direction** | **string**| Filter by Direction | [optional] |
| **source_ip** | **string**| Filter by caller IP. This filter applies to legacy reports only. | [optional] |
| **caller** | **string**| Backward-compatible alias of &#x60;source&#x60;. | [optional] |
| **callee** | **string**| Backward-compatible alias of &#x60;destination&#x60;. | [optional] |
| **call_direction** | **string**| Backward-compatible alias of &#x60;direction&#x60;. | [optional] |

### Return type

[**\ParInfinity\Model\GetVoiceReports**](../Model/GetVoiceReports.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
