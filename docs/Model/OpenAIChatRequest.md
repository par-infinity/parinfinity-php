# OpenAIChatRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**model** | **string** | A model &#x60;id&#x60; of **List models (OpenAI format)**. |
**messages** | [**\ParInfinity\Model\ChatMessage[]**](ChatMessage.md) |  |
**max_tokens** | **int** | Most tokens the answer may have; &#x60;max_completion_tokens&#x60; is the same. The highest value is a limit of your account. | [optional]
**max_completion_tokens** | **int** |  | [optional]
**stream** | **bool** | &#x60;true&#x60;: the answer comes in parts, as server-sent events that end with &#x60;data: [DONE]&#x60;. | [optional] [default to false]
**stream_options** | [**\ParInfinity\Model\OpenAIChatRequestStreamOptions**](OpenAIChatRequestStreamOptions.md) |  | [optional]
**user** | **string** | Accepted, not used. | [optional]
**temperature** | **float** |  | [optional]
**top_p** | **float** |  | [optional]
**seed** | **int** |  | [optional]
**stop** | **mixed** | A text or a list of texts. | [optional]
**tools** | **array<string,mixed>[]** |  | [optional]
**tool_choice** | **mixed** | A text such as &#x60;auto&#x60;, or an object. | [optional]
**response_format** | **array<string,mixed>** |  | [optional]
**frequency_penalty** | **float** |  | [optional]
**presence_penalty** | **float** |  | [optional]
**parallel_tool_calls** | **bool** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
