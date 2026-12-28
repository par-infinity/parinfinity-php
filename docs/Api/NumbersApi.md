# ParInfinity\NumbersApi

Buy and Manage Virtual Numbers

All URIs are relative to https://api.par-infinity.com/api/v1, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**inboundCategories()**](NumbersApi.md#inboundCategories) | **GET** /inbound/categories/ | Get Categories |
| [**inboundCountries()**](NumbersApi.md#inboundCountries) | **GET** /inbound/countries/ | Get Countries |
| [**inboundCountry()**](NumbersApi.md#inboundCountry) | **GET** /inbound/countries/{country_id}/ | Get Country |
| [**inboundDestination()**](NumbersApi.md#inboundDestination) | **GET** /inbound/destinations/{destination_id}/ | Get Destination |
| [**inboundDestinations()**](NumbersApi.md#inboundDestinations) | **GET** /inbound/destinations/ | Get Destinations |
| [**inboundNumber()**](NumbersApi.md#inboundNumber) | **GET** /inbound/numbers/{number_id}/ | Get Number |
| [**inboundNumberPatch()**](NumbersApi.md#inboundNumberPatch) | **PATCH** /inbound/numbers/{number_id}/ | Update Number |
| [**inboundNumberRelease()**](NumbersApi.md#inboundNumberRelease) | **DELETE** /inbound/numbers/{number_id}/ | Release Number |
| [**inboundNumbers()**](NumbersApi.md#inboundNumbers) | **GET** /inbound/numbers/ | Get Numbers |
| [**inboundOrder()**](NumbersApi.md#inboundOrder) | **GET** /inbound/orders/{order_id}/ | Get Order |
| [**inboundOrders()**](NumbersApi.md#inboundOrders) | **GET** /inbound/orders/ | Get Orders |
| [**inboundPackage()**](NumbersApi.md#inboundPackage) | **GET** /inbound/packages/{package_id}/ | Get Package |
| [**inboundPackages()**](NumbersApi.md#inboundPackages) | **GET** /inbound/packages/ | Get Packages |
| [**inboundTrunkCreate()**](NumbersApi.md#inboundTrunkCreate) | **POST** /inbound/trunks/ | Create Inbound Trunk |
| [**inboundTrunkDelete()**](NumbersApi.md#inboundTrunkDelete) | **DELETE** /inbound/trunks/{trunk_id}/ | Delete Inbound Trunk |
| [**inboundTrunkGet()**](NumbersApi.md#inboundTrunkGet) | **GET** /inbound/trunks/{trunk_id}/ | Get Inbound Trunk |
| [**inboundTrunkUpdate()**](NumbersApi.md#inboundTrunkUpdate) | **PATCH** /inbound/trunks/{trunk_id}/ | Update Inbound Trunk |
| [**inboundTrunksList()**](NumbersApi.md#inboundTrunksList) | **GET** /inbound/trunks/ | List Inbound Trunks |
| [**inboundTypes()**](NumbersApi.md#inboundTypes) | **GET** /inbound/types/ | Get Types |
| [**postInboundOrders()**](NumbersApi.md#postInboundOrders) | **POST** /inbound/orders/ | Create Order |


## `inboundCategories()`

```php
inboundCategories(): \ParInfinity\Model\GetInboundCategories
```

Get Categories

Returns Categories available for Numbers.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->inboundCategories();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundCategories: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\GetInboundCategories**](../Model/GetInboundCategories.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundCountries()`

```php
inboundCountries(): \ParInfinity\Model\GetInboundCountriesResponse
```

Get Countries

Returns a list of countries where virtual numbers are available.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->inboundCountries();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundCountries: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\GetInboundCountriesResponse**](../Model/GetInboundCountriesResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundCountry()`

```php
inboundCountry($country_id): \ParInfinity\Model\GetInboundCountryResponse
```

Get Country

Returns country information for the specified country id. An unknown ID answers `200` with an empty `data` object.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$country_id = 'country_id_example'; // string | Unique ID of the country

try {
    $result = $apiInstance->inboundCountry($country_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundCountry: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **country_id** | **string**| Unique ID of the country | |

### Return type

[**\ParInfinity\Model\GetInboundCountryResponse**](../Model/GetInboundCountryResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundDestination()`

```php
inboundDestination($destination_id): \ParInfinity\Model\GetInboundDestination
```

Get Destination

Returns destination information for the specified destination id. An unknown ID answers `200` with an empty `data` object.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$destination_id = 'destination_id_example'; // string | Unique ID of the destination

try {
    $result = $apiInstance->inboundDestination($destination_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundDestination: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **destination_id** | **string**| Unique ID of the destination | |

### Return type

[**\ParInfinity\Model\GetInboundDestination**](../Model/GetInboundDestination.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundDestinations()`

```php
inboundDestinations($page_number, $page_size, $name, $destination_type, $country_id): \ParInfinity\Model\GetInboundDestinations
```

Get Destinations

Returns Destinations for Numbers.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$page_number = 1; // int | Page number, starting at 1
$page_size = 10; // int | Items per page
$name = Aachen; // string | Filter by destination name
$destination_type = toll_free; // string | Filter by destination type
$country_id = 98c0e625-a96a-495e-a4eb-da26d5e75a2c; // string | Filter by country id

try {
    $result = $apiInstance->inboundDestinations($page_number, $page_size, $name, $destination_type, $country_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundDestinations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page_number** | **int**| Page number, starting at 1 | [optional] [default to 1] |
| **page_size** | **int**| Items per page | [optional] [default to 10] |
| **name** | **string**| Filter by destination name | [optional] |
| **destination_type** | **string**| Filter by destination type | [optional] |
| **country_id** | **string**| Filter by country id | [optional] |

### Return type

[**\ParInfinity\Model\GetInboundDestinations**](../Model/GetInboundDestinations.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundNumber()`

```php
inboundNumber($number_id): \ParInfinity\Model\GetInboundNumber
```

Get Number

Get details of specific number. An unknown ID answers `200` with an empty `data` object.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$number_id = 'number_id_example'; // string | Unique ID of the Number

try {
    $result = $apiInstance->inboundNumber($number_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundNumber: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **number_id** | **string**| Unique ID of the Number | |

### Return type

[**\ParInfinity\Model\GetInboundNumber**](../Model/GetInboundNumber.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundNumberPatch()`

```php
inboundNumberPatch($number_id, $update_number_request): \ParInfinity\Model\UpdateNumberResponse
```

Update Number

Update where the number's incoming calls go. The change is applied to the call routing straight away, the same as saving the number on the Numbers page (office hours set on the page are kept; SMS routing and status are not changed).  - `extension`, `ring_group`, `ivr`: your PBX's extension number, ring group ID or IVR menu ID. - `number`: the number to forward calls to (digits only). - `inbound_trunk`: the `trunk_id` of one of your inbound trunks (`GET /inbound/trunks/`). - `ip`: the `trunk_id` of an inbound trunk, or (older form) an IPv4 address: an equivalent inbound trunk is then   created for it.  `flow` and an empty type are not accepted (`422`): calls must go to a destination. A number with office hours can only forward to `extension`, `ring_group`, `ivr` or `number`; turn the office hours off on the Numbers page first. A destination that cannot be used answers `422` with the reason.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$number_id = 'number_id_example'; // string | Unique ID of the Number
$update_number_request = new \ParInfinity\Model\UpdateNumberRequest(); // \ParInfinity\Model\UpdateNumberRequest

try {
    $result = $apiInstance->inboundNumberPatch($number_id, $update_number_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundNumberPatch: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **number_id** | **string**| Unique ID of the Number | |
| **update_number_request** | [**\ParInfinity\Model\UpdateNumberRequest**](../Model/UpdateNumberRequest.md)|  | |

### Return type

[**\ParInfinity\Model\UpdateNumberResponse**](../Model/UpdateNumberResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundNumberRelease()`

```php
inboundNumberRelease($number_id): \ParInfinity\Model\ReleaseNumberResponse
```

Release Number

Release a number from your account, the same as **Delete** on the portal's Numbers page: calls and SMS to it stop straight away, it is removed from your PBX and returned to stock, and a cancellation charge applies by your account's number policy (bundle numbers: none). This cannot be undone.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$number_id = 'number_id_example'; // string | Unique ID of the Number

try {
    $result = $apiInstance->inboundNumberRelease($number_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundNumberRelease: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **number_id** | **string**| Unique ID of the Number | |

### Return type

[**\ParInfinity\Model\ReleaseNumberResponse**](../Model/ReleaseNumberResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundNumbers()`

```php
inboundNumbers($page_number, $page_size, $destination_id): \ParInfinity\Model\GetInboundNumbers
```

Get Numbers

Get List of Numbers

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$page_number = 1; // int | Page number, starting at 1
$page_size = 10; // int | Items per page
$destination_id = 'destination_id_example'; // string | Filter by destination id

try {
    $result = $apiInstance->inboundNumbers($page_number, $page_size, $destination_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundNumbers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page_number** | **int**| Page number, starting at 1 | [optional] [default to 1] |
| **page_size** | **int**| Items per page | [optional] [default to 10] |
| **destination_id** | **string**| Filter by destination id | [optional] |

### Return type

[**\ParInfinity\Model\GetInboundNumbers**](../Model/GetInboundNumbers.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundOrder()`

```php
inboundOrder($order_id): \ParInfinity\Model\GetInboundOrder
```

Get Order

Get details of specific order. An unknown ID answers `200` with an empty `data` object.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$order_id = 'order_id_example'; // string | Unique ID of the Order

try {
    $result = $apiInstance->inboundOrder($order_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundOrder: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **order_id** | **string**| Unique ID of the Order | |

### Return type

[**\ParInfinity\Model\GetInboundOrder**](../Model/GetInboundOrder.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundOrders()`

```php
inboundOrders($page_number, $page_size): \ParInfinity\Model\GetInboundOrders
```

Get Orders

Get List of Orders

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$page_number = 1; // int | Page number, starting at 1
$page_size = 10; // int | Items per page

try {
    $result = $apiInstance->inboundOrders($page_number, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundOrders: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page_number** | **int**| Page number, starting at 1 | [optional] [default to 1] |
| **page_size** | **int**| Items per page | [optional] [default to 10] |

### Return type

[**\ParInfinity\Model\GetInboundOrders**](../Model/GetInboundOrders.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundPackage()`

```php
inboundPackage($package_id): \ParInfinity\Model\GetInboundPackage
```

Get Package

Returns package information for the specified package id. An unknown ID answers `200` with an empty `data` object.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$package_id = 'package_id_example'; // string | Unique ID of the package

try {
    $result = $apiInstance->inboundPackage($package_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundPackage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **package_id** | **string**| Unique ID of the package | |

### Return type

[**\ParInfinity\Model\GetInboundPackage**](../Model/GetInboundPackage.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundPackages()`

```php
inboundPackages($page_number, $page_size, $destination_id, $category_id, $country_id): \ParInfinity\Model\GetInboundPackages
```

Get Packages

Get List of Inbound Number Packages

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$page_number = 1; // int | Page number, starting at 1
$page_size = 10; // int | Items per page
$destination_id = b48a8a9d-0c76-46f1-9348-c988953e51d8; // string | Filter by destination id
$category_id = 235cd147-0cd7-454a-aff5-a5ce93196c38; // string | Filter by category ID (a UUID from `GET /inbound/categories/`) or, when your account buys bundles, by one bundle: \"<category id>__<plan>\", as returned in `category_id`.
$country_id = 98c0e625-a96a-495e-a4eb-da26d5e75a2c; // string | Filter by country id

try {
    $result = $apiInstance->inboundPackages($page_number, $page_size, $destination_id, $category_id, $country_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundPackages: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page_number** | **int**| Page number, starting at 1 | [optional] [default to 1] |
| **page_size** | **int**| Items per page | [optional] [default to 10] |
| **destination_id** | **string**| Filter by destination id | [optional] |
| **category_id** | **string**| Filter by category ID (a UUID from &#x60;GET /inbound/categories/&#x60;) or, when your account buys bundles, by one bundle: \&quot;&lt;category id&gt;__&lt;plan&gt;\&quot;, as returned in &#x60;category_id&#x60;. | [optional] |
| **country_id** | **string**| Filter by country id | [optional] |

### Return type

[**\ParInfinity\Model\GetInboundPackages**](../Model/GetInboundPackages.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundTrunkCreate()`

```php
inboundTrunkCreate($create_inbound_trunk_request): \ParInfinity\Model\CreateInboundTrunkResponse
```

Create Inbound Trunk

Create an inbound trunk. Then point numbers at it with `PATCH /inbound/numbers/{number_id}/` (`voice_forward_type`: `inbound_trunk`, `voice_forward_destination`: the `trunk_id`) or when ordering numbers.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_inbound_trunk_request = new \ParInfinity\Model\CreateInboundTrunkRequest(); // \ParInfinity\Model\CreateInboundTrunkRequest

try {
    $result = $apiInstance->inboundTrunkCreate($create_inbound_trunk_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundTrunkCreate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_inbound_trunk_request** | [**\ParInfinity\Model\CreateInboundTrunkRequest**](../Model/CreateInboundTrunkRequest.md)|  | |

### Return type

[**\ParInfinity\Model\CreateInboundTrunkResponse**](../Model/CreateInboundTrunkResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundTrunkDelete()`

```php
inboundTrunkDelete($trunk_id): \ParInfinity\Model\DeleteInboundTrunkResponse
```

Delete Inbound Trunk

Delete a trunk. Refused (`422`, with the numbers) while numbers forward to it: change their forwarding first.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$trunk_id = 'trunk_id_example'; // string

try {
    $result = $apiInstance->inboundTrunkDelete($trunk_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundTrunkDelete: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **trunk_id** | **string**|  | |

### Return type

[**\ParInfinity\Model\DeleteInboundTrunkResponse**](../Model/DeleteInboundTrunkResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundTrunkGet()`

```php
inboundTrunkGet($trunk_id): \ParInfinity\Model\GetInboundTrunkResponse
```

Get Inbound Trunk

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$trunk_id = 'trunk_id_example'; // string

try {
    $result = $apiInstance->inboundTrunkGet($trunk_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundTrunkGet: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **trunk_id** | **string**|  | |

### Return type

[**\ParInfinity\Model\GetInboundTrunkResponse**](../Model/GetInboundTrunkResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundTrunkUpdate()`

```php
inboundTrunkUpdate($trunk_id, $update_inbound_trunk_request): \ParInfinity\Model\UpdateInboundTrunkResponse
```

Update Inbound Trunk

Change a trunk. Send only the fields to change; the others are kept. Every number forwarding to the trunk is re-routed straight away (`numbers_updated`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$trunk_id = 'trunk_id_example'; // string
$update_inbound_trunk_request = new \ParInfinity\Model\UpdateInboundTrunkRequest(); // \ParInfinity\Model\UpdateInboundTrunkRequest

try {
    $result = $apiInstance->inboundTrunkUpdate($trunk_id, $update_inbound_trunk_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundTrunkUpdate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **trunk_id** | **string**|  | |
| **update_inbound_trunk_request** | [**\ParInfinity\Model\UpdateInboundTrunkRequest**](../Model/UpdateInboundTrunkRequest.md)|  | |

### Return type

[**\ParInfinity\Model\UpdateInboundTrunkResponse**](../Model/UpdateInboundTrunkResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundTrunksList()`

```php
inboundTrunksList(): \ParInfinity\Model\ListInboundTrunksResponse
```

List Inbound Trunks

Your inbound trunks: where we deliver calls to your numbers (your server's IPs, the transport and how the called number is rewritten). A number uses one when its `voice_forward_type` is `inbound_trunk` (or `ip`) and its `voice_forward_destination` is the `trunk_id`. The same trunks are on the portal under **Numbers → Inbound trunks**. Enterprise and Wholesale accounts; needs the *numbers* scope.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->inboundTrunksList();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundTrunksList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\ListInboundTrunksResponse**](../Model/ListInboundTrunksResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inboundTypes()`

```php
inboundTypes(): \ParInfinity\Model\GetInboundTypes
```

Get Types

Returns Types available for Numbers.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->inboundTypes();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->inboundTypes: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\GetInboundTypes**](../Model/GetInboundTypes.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `postInboundOrders()`

```php
postInboundOrders($create_number_order_request): \ParInfinity\Model\PostInboundOrder
```

Create Order

Create an Order

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\NumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_number_order_request = {"package_id":"12345dabuasdni23ndas","category_id":"fc817204-79ee-4af1-b69c-1eccd8ec3935","quantity":1,"channels":1,"kyc_id":"2nbiu298das34","voice_forward_type":"extension","voice_forward_destination":"1234"}; // \ParInfinity\Model\CreateNumberOrderRequest

try {
    $result = $apiInstance->postInboundOrders($create_number_order_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NumbersApi->postInboundOrders: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_number_order_request** | [**\ParInfinity\Model\CreateNumberOrderRequest**](../Model/CreateNumberOrderRequest.md)|  | |

### Return type

[**\ParInfinity\Model\PostInboundOrder**](../Model/PostInboundOrder.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
