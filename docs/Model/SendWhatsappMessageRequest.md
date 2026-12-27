# SendWhatsappMessageRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**message_type** | **string** |  |
**from** | **string** | One of your WhatsApp numbers (&#x60;phone_number&#x60;). |
**to** | **string** | The number to send to, with country code. |
**message** | **string** | Text. Required for &#x60;text&#x60;. | [optional]
**preview_url** | **bool** | &#x60;text&#x60;: show a preview of a link in the text. | [optional] [default to true]
**longitude** | **string** | &#x60;location&#x60;, or a template with a location header. | [optional]
**latitude** | **string** | &#x60;location&#x60;, or a template with a location header. | [optional]
**location_name** | **string** |  | [optional]
**location_address** | **string** |  | [optional]
**media_id** | **string** | ID of a WhatsApp media file saved in the portal. | [optional]
**link** | **string** | &#x60;https://&#x60; link to the file, when you do not use &#x60;media_id&#x60;. | [optional]
**filename** | **string** | File name shown for a document. | [optional]
**template_id** | **string** | Required for &#x60;template&#x60;. | [optional]
**header_variable** | **string** |  | [optional]
**body_variables** | **string** | Values of the template text, in order, separated by commas. For a template with named variables: in the order the names first appear in the text. | [optional]
**url_variable** | **string** |  | [optional]
**interactive_id** | **string** | Required for &#x60;interactive&#x60;. | [optional]
**replied_by** | **string** | Optional. A name to store with the message. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
