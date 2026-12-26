# SendEmailRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**from** | **string** | A mailbox of your account. |
**to** | **string[]** | Main recipients. &#x60;to&#x60;, &#x60;cc&#x60; and &#x60;bcc&#x60; together may have at most 20 addresses. |
**cc** | **string[]** | Optional. Copy recipients, visible to everyone who gets the email. | [optional]
**bcc** | **string[]** | Optional. Copy recipients the others do not see. | [optional]
**subject** | **string** |  | [optional] [default to 'No Subject']
**message** | **string** | The body of the email, as plain text or HTML (see &#x60;message_type&#x60;). |
**message_type** | **string** | &#x60;text&#x60;: &#x60;message&#x60; is sent as plain text. &#x60;html&#x60;: &#x60;message&#x60; is sent as HTML. |
**attachments** | **string[]** | Media Center IDs or &#x60;https://&#x60; links. | [optional]
**file_names** | **string[]** | Optional. One name for each attachment, in the same order. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
