# SmsSendResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**status** | **string** |  | [optional]
**message** | **string** |  | [optional]
**origination_message_id** | **mixed** | The message ID. For a message longer than 159 characters, a list with one ID per joined SMS. | [optional]
**otp** | **string** | Only when the message had &#x60;#OTP4#&#x60; or &#x60;#OTP6#&#x60;: the code that was sent. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
