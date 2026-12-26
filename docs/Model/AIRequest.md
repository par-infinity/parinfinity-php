# AIRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**request_id** | **string** |  |
**model** | **string** |  |
**state** | **string** |  |
**currency** | **string** |  |
**reserved** | **string** | Amount reserved from your balance, as decimal text. |
**charged** | **string** | Amount charged, as decimal text; null until it is settled. | [optional]
**usage** | [**\ParInfinity\Model\AIUsage**](AIUsage.md) |  | [optional]
**result** | **array<string,mixed>** | The answer of the model: &#x60;choices&#x60; for a chat completion, &#x60;text&#x60; for a transcription, with &#x60;model&#x60; &#x3D; the model you asked for. Null until the request is completed. | [optional]
**error** | **string** | A short text when the request failed. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
