# RcsSuggestion

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**type** | **string** | - &#x60;reply&#x60;: sends its text back to you - &#x60;url&#x60;: needs &#x60;url&#x60; - &#x60;dial&#x60;: needs &#x60;phone_number&#x60; - &#x60;location&#x60;: needs &#x60;latitude&#x60; and &#x60;longitude&#x60;, or &#x60;query&#x60; - &#x60;share_location&#x60;: asks the user for a location - &#x60;calendar&#x60;: needs &#x60;title&#x60;, &#x60;start_time&#x60; and &#x60;end_time&#x60; - &#x60;copy&#x60;: needs &#x60;copy_text&#x60; |
**text** | **string** |  |
**reply_id** | **string** | Your own value, sent back in &#x60;rcs_received&#x60; when the user taps it. Without it, &#x60;text&#x60; is sent back. | [optional]
**persistent** | **bool** | Only for &#x60;text&#x60; messages, at most 4. The button stays with the message in Google Messages. | [optional]
**url** | **string** |  | [optional]
**webview** | **string** | Opens &#x60;url&#x60; inside the messages app, where the phone supports it | [optional]
**phone_number** | **string** |  | [optional]
**latitude** | **float** |  | [optional]
**longitude** | **float** |  | [optional]
**label** | **string** | Name shown at the location | [optional]
**query** | **string** | Text to search on the map, instead of &#x60;latitude&#x60; and &#x60;longitude&#x60; | [optional]
**title** | **string** | Calendar event title | [optional]
**description** | **string** | Calendar event description, or the description of a webview for screen readers | [optional]
**start_time** | **\DateTime** |  | [optional]
**end_time** | **\DateTime** |  | [optional]
**copy_text** | **string** |  | [optional]
**fallback_url** | **string** | Opened when the phone does not support the action | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
