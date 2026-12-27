# SendRcsMessageRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**from** | **string** | The ID of your RCS agent, with or without &#x60;@rbm.goog&#x60; |
**to** | **string** | Number in international format |
**message_type** | **string** |  |
**traffic_type** | **string** | Required, except for a template (then it replaces the template&#39;s own) | [optional]
**ttl** | **int** | Seconds after which an undelivered message is taken back (6 seconds to 15 days). Without it Google keeps trying. | [optional]
**message** | **string** |  | [optional]
**media_id** | **string** |  | [optional]
**link** | **string** | Public link of the file | [optional]
**thumbnail** | **string** | Public link of a small preview image (up to 100 kB) | [optional]
**card** | [**\ParInfinity\Model\RcsCard**](RcsCard.md) |  | [optional]
**cards** | [**\ParInfinity\Model\RcsCard[]**](RcsCard.md) |  | [optional]
**card_width** | **string** | Only for &#x60;carousel&#x60; | [optional] [default to 'medium']
**fit** | **bool** | For &#x60;card&#x60; (vertical) and &#x60;carousel&#x60;. &#x60;true&#x60; shows the whole image or video instead of cropping it. | [optional] [default to false]
**template_id** | **string** |  | [optional]
**variables** | **string[]** | The values for &#x60;{{1}}&#x60;, &#x60;{{2}}&#x60; and so on, in this order | [optional]
**suggestions** | [**\ParInfinity\Model\RcsSuggestion[]**](RcsSuggestion.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
