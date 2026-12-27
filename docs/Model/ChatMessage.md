# ChatMessage

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**role** | **string** |  |
**content** | **mixed** | Text, or a list of parts (text and, for some models, images). May be null only for an &#x60;assistant&#x60; message with &#x60;tool_calls&#x60;. | [optional]
**tool_calls** | **array<string,mixed>[]** |  | [optional]
**tool_call_id** | **string** | Required for the role &#x60;tool&#x60;. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
