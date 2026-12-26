# SmsStatusItem

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**message_id** | **string** |  | [optional]
**status** | **string** | &#x60;ESME_ROK&#x60; once the operator accepted the message; after the delivery receipt, the final result: &#x60;DELIVRD&#x60;, &#x60;UNDELIV&#x60;, &#x60;REJECTD&#x60;, &#x60;EXPIRED&#x60;, &#x60;DELETED&#x60; or &#x60;UNKNOWN&#x60; (also in &#x60;delivery_report.status&#x60;). Other &#x60;ESME_…&#x60; values: refused when submitted. | [optional]
**from** | **string** |  | [optional]
**to** | **string** |  | [optional]
**country** | **string** |  | [optional]
**country_code** | **string** |  | [optional]
**message_count** | **string** |  | [optional]
**direction** | **string** |  | [optional]
**sent_at** | **\DateTime** |  | [optional]
**delivery_report** | [**\ParInfinity\Model\SmsStatusItemDeliveryReport**](SmsStatusItemDeliveryReport.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
