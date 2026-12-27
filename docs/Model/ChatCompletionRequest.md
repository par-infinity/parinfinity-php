# ChatCompletionRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**model** | **string** | A model enabled for your account. |
**messages** | [**\ParInfinity\Model\ChatMessage[]**](ChatMessage.md) | The conversation so far, oldest first. |
**max_output_tokens** | **int** | Most tokens the answer may have. The highest value is a limit of your account. | [optional]
**stream** | **bool** | &#x60;true&#x60;: the answer comes in parts, as server-sent events. | [optional] [default to false]
**extra_args** | [**\ParInfinity\Model\ChatExtraArgs**](ChatExtraArgs.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
