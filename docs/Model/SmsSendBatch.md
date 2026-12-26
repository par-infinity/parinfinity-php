# SmsSendBatch

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**from** | **string** | Approved sender ID or number. Leave it out to use the sender ID saved in the portal for the country of each number. | [optional]
**sender_by_country** | **bool** | Optional. true: use the sender ID saved in the portal for the country of each number, and &#x60;from&#x60; for the other countries. | [optional]
**phone_numbers** | **string[]** |  |
**message** | **string** |  |
**bind_name** | **string** |  |
**campaign_name** | **string** |  |
**pe_id** | **string** | Optional. Send pe_id and template_id together. | [optional]
**template_id** | **string** | Optional. Send pe_id and template_id together. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
