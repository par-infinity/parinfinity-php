# ParInfinity\FlowApi

Start your flows

All URIs are relative to https://api.par-infinity.com/api/v1, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**executeFlow()**](FlowApi.md#executeFlow) | **POST** /flow/{flow_id}/ | Start a flow |


## `executeFlow()`

```php
executeFlow($flow_id, $request_body): \ParInfinity\Model\ExecuteFlowResponse
```

Start a flow

Start one of your flows. The JSON object you send becomes the flow's variables. The flow runs in the background: the answer says that it was started, not that it finished. The API key needs the **flow_builder** scope, and your main KYC must be completed.  A flow that is switched off answers `200` with `status` `disabled` and is not started.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\FlowApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$flow_id = 'flow_id_example'; // string | The flow's ID: the last part of the URL shown in the flow builder
$request_body = NULL; // array<string,mixed>

try {
    $result = $apiInstance->executeFlow($flow_id, $request_body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FlowApi->executeFlow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **flow_id** | **string**| The flow&#39;s ID: the last part of the URL shown in the flow builder | |
| **request_body** | [**array<string,mixed>**](../Model/mixed.md)|  | |

### Return type

[**\ParInfinity\Model\ExecuteFlowResponse**](../Model/ExecuteFlowResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
