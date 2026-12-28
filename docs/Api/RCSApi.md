# ParInfinity\RCSApi

Send RCS messages (Google RCS for Business) from your own agents, check numbers and list your agents and templates

All URIs are relative to https://api.par-infinity.com/api/v1, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**listRcsAgents()**](RCSApi.md#listRcsAgents) | **GET** /rcs/agents/ | List your RCS agents |
| [**listRcsTemplates()**](RCSApi.md#listRcsTemplates) | **GET** /rcs/templates/ | List your RCS templates |
| [**rcsCapabilities()**](RCSApi.md#rcsCapabilities) | **GET** /rcs/capabilities/ | Check if a number can receive RCS |
| [**rcsMessageStatus()**](RCSApi.md#rcsMessageStatus) | **GET** /rcs/status/ | Get the status of an RCS message |
| [**revokeRcsMessage()**](RCSApi.md#revokeRcsMessage) | **POST** /rcs/revoke/ | Take back an RCS message |
| [**sendRcsMessage()**](RCSApi.md#sendRcsMessage) | **POST** /rcs/send/ | Send an RCS message |


## `listRcsAgents()`

```php
listRcsAgents(): \ParInfinity\Model\ListRcsAgentsResponse
```

List your RCS agents

The API key needs the **rcs** scope and RCS must be active on your account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\RCSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listRcsAgents();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RCSApi->listRcsAgents: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\ListRcsAgentsResponse**](../Model/ListRcsAgentsResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listRcsTemplates()`

```php
listRcsTemplates(): \ParInfinity\Model\ListRcsTemplatesResponse
```

List your RCS templates

The API key needs the **rcs** scope and RCS must be active on your account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\RCSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listRcsTemplates();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RCSApi->listRcsTemplates: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\ParInfinity\Model\ListRcsTemplatesResponse**](../Model/ListRcsTemplatesResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `rcsCapabilities()`

```php
rcsCapabilities($from, $to): \ParInfinity\Model\RcsCapabilitiesResponse
```

Check if a number can receive RCS

The API key needs the **rcs** scope and RCS must be active on your account.  `reachable` is `false` when the phone has no RCS, or when your agent is not launched on its network. `features` lists what the phone supports.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\RCSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from = my-agent; // string | Agent ID
$to = 12025550123; // string | Number in international format

try {
    $result = $apiInstance->rcsCapabilities($from, $to);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RCSApi->rcsCapabilities: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from** | **string**| Agent ID | |
| **to** | **string**| Number in international format | |

### Return type

[**\ParInfinity\Model\RcsCapabilitiesResponse**](../Model/RcsCapabilitiesResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `rcsMessageStatus()`

```php
rcsMessageStatus($message_id): \ParInfinity\Model\RcsMessageStatusResponse
```

Get the status of an RCS message

The API key needs the **rcs** scope and RCS must be active on your account.  `status` is `queued`, `sent`, `delivered`, `read`, `failed`, `revoked`, or `expired` (its `ttl` ended before it was delivered).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\RCSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$message_id = 0b7f2c3e-6a41-4c2d-9d55-2f1e8a7b9c10; // string | `id` from **Send an RCS message**

try {
    $result = $apiInstance->rcsMessageStatus($message_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RCSApi->rcsMessageStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **message_id** | **string**| &#x60;id&#x60; from **Send an RCS message** | |

### Return type

[**\ParInfinity\Model\RcsMessageStatusResponse**](../Model/RcsMessageStatusResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `revokeRcsMessage()`

```php
revokeRcsMessage($revoke_rcs_message_request): \ParInfinity\Model\RevokeRcsMessageResponse
```

Take back an RCS message

The API key needs the **rcs** scope and RCS must be active on your account.  Works while the message is `sent` and not delivered yet. `revoked` is `false` when it was too late.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\RCSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$revoke_rcs_message_request = {"message_id":"0b7f2c3e-6a41-4c2d-9d55-2f1e8a7b9c10"}; // \ParInfinity\Model\RevokeRcsMessageRequest

try {
    $result = $apiInstance->revokeRcsMessage($revoke_rcs_message_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RCSApi->revokeRcsMessage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **revoke_rcs_message_request** | [**\ParInfinity\Model\RevokeRcsMessageRequest**](../Model/RevokeRcsMessageRequest.md)|  | |

### Return type

[**\ParInfinity\Model\RevokeRcsMessageResponse**](../Model/RevokeRcsMessageResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendRcsMessage()`

```php
sendRcsMessage($send_rcs_message_request): \ParInfinity\Model\SendRcsMessageResponse
```

Send an RCS message

The API key needs the **rcs** scope and RCS must be active on your account. Your main KYC must be completed.  What to send depends on `message_type`:  - `text`: `message` (up to 3072 characters). - `file`: `media_id` (from **Media**) or `link`, and optionally `thumbnail`. Links must be public and must not redirect. - `card`: `card`, one rich card. - `carousel`: `cards`, 2 to 10 rich cards, and optionally `card_width`. - `template`: `template_id` and its `variables`. Templates are made on **RCS → Templates**.  `suggestions` adds up to 11 buttons below the message (reply, open a link, call, show or share a location, calendar event, copy text). A card has up to 4 of its own.  The answer is `200` also when Google refused the message: check `status` (`sent` or `failed`). `error_code` `404` means that the number cannot be reached by RCS with this agent: send it another way, for example by SMS. `503` in `error_code` means Google was busy and did not take the message.  A message is charged when it is delivered: the text rate of your RCS rate plan for `text`, the rich rate for everything else. If RCS is blocked in your rate plan, the answer is `403`.  A number on your opt-out list for RCS answers `403`. After a user taps **Unsubscribe** in Google Messages, only messages with `traffic_type` `authentication`, `service_request` or `acknowledgement` can be sent to them.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\RCSApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_rcs_message_request = {"from":"my-agent","to":"12025550123","message_type":"text","traffic_type":"transaction","message":"Your order has been shipped"}; // \ParInfinity\Model\SendRcsMessageRequest

try {
    $result = $apiInstance->sendRcsMessage($send_rcs_message_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling RCSApi->sendRcsMessage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **send_rcs_message_request** | [**\ParInfinity\Model\SendRcsMessageRequest**](../Model/SendRcsMessageRequest.md)|  | |

### Return type

[**\ParInfinity\Model\SendRcsMessageResponse**](../Model/SendRcsMessageResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
