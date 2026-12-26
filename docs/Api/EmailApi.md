# ParInfinity\EmailApi

Send email from your own mailboxes

All URIs are relative to https://api.par-infinity.com/api/v1, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**sendEmail()**](EmailApi.md#sendEmail) | **POST** /mail/send/ | Send an email |


## `sendEmail()`

```php
sendEmail($send_email_request): \ParInfinity\Model\SendEmailResponse
```

Send an email

Send one email from a mailbox of your account. The API key needs the **mail** scope, and your main KYC must be completed.  - `from` is a mailbox saved under **Mail → Settings**. - Up to 20 recipients in total (`to`, `cc` and `bcc`), and 200 emails per account per day (UTC). - Addresses that opted out of your emails are left out. If every `to` address opted out, nothing is sent. - Attachments: up to 10 files, 20 MB together. Give a Media Center ID, or an `https://` link on a public   address and the standard port. Redirects are not followed. - `server_id` is the ID of the email in your mail logs. \"Email Sent\" means the mail server accepted the email,   not that it was delivered.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure API key authorization: ApiKeyAuth
$config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKey('Authorization', 'YOUR_API_KEY');
// Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
// $config = ParInfinity\Configuration::getDefaultConfiguration()->setApiKeyPrefix('Authorization', 'Bearer');


$apiInstance = new ParInfinity\Api\EmailApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_email_request = {"from":"sales@example.com","to":["customer@example.org"],"subject":"Your order","message":"<p>Thank you for your order.</p>","message_type":"html"}; // \ParInfinity\Model\SendEmailRequest

try {
    $result = $apiInstance->sendEmail($send_email_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EmailApi->sendEmail: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **send_email_request** | [**\ParInfinity\Model\SendEmailRequest**](../Model/SendEmailRequest.md)|  | |

### Return type

[**\ParInfinity\Model\SendEmailResponse**](../Model/SendEmailResponse.md)

### Authorization

[ApiKeyAuth](../../README.md#ApiKeyAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
