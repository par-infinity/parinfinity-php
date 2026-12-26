# NumberPackageCategory

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**category_id** | **string** | ID to order with. A category ID (a UUID), or for a bundle \&quot;&lt;category id&gt;__&lt;plan&gt;\&quot;, for example fc817204-79ee-4af1-b69c-1eccd8ec3935__starter_line. |
**nrc** | **float** |  |
**mrc** | **float** |  |
**landline_voice_fee** | **float** |  |
**mobile_voice_fee** | **float** |  |
**initial_pulse** | **int** |  |
**incremental_pulse** | **int** |  |
**sms_fee** | **float** | Only when &#x60;sms_out&#x60; is true. | [optional]
**default_channels** | **int** |  |
**voice_in** | **bool** |  |
**voice_out** | **bool** |  |
**sms_in** | **bool** |  |
**sms_out** | **bool** |  |
**fax** | **bool** |  |
**emergency** | **bool** |  |
**pstn** | **bool** |  |
**document_type** | **string** |  |
**documents** | **string[]** |  |
**delivery_time** | **int** |  |
**contract_period** | **int** |  |
**bundle** | **string** | Name of the bundle. This field and the ones below are sent only for bundles, whose category_id is \&quot;&lt;category id&gt;__&lt;plan&gt;\&quot;. | [optional]
**included_minutes** | **int** | Inbound minutes included per month. | [optional]
**overage_per_minute** | **float** | Price per extra minute after the included minutes, for callers in the number&#39;s own country. | [optional]
**caller_country_rates** | [**\ParInfinity\Model\CallerCountryRate[]**](CallerCountryRate.md) | Rates per extra minute, after the included minutes, for callers from other countries than the number&#39;s own, lowest rate first. Callers in the number&#39;s own country pay overage_per_minute, and so do callers from a country that is not listed when no entry holds \&quot;other\&quot;. An empty list means that every caller pays overage_per_minute. | [optional]
**after_minutes** | **string** | What happens when the included minutes are used up. \&quot;connect\&quot; &#x3D; calls go on at the extra-minute rate; \&quot;block\&quot; &#x3D; new calls are rejected until the renewal. | [optional]
**minimum_term_months** | **int** | Minimum term in full months, paid in advance. | [optional]
**billing** | **string** | Bundles are billed by calendar month. | [optional]
**renewal_day** | **int** | Day of the month on which the bundle and its minutes renew. | [optional]
**first_invoice** | **string** | What the first invoice covers. Charges count from the day the number is assigned; a difference to the day of the order is corrected on the balance. | [optional]
**included_channels** | **int** |  | [optional]
**max_channels** | **int** |  | [optional]
**upgradeable** | **bool** | Whether extra channels can be added. | [optional]
**extra_channel_nrc** | **float** | One-time price per extra channel; null when channels cannot be added. | [optional]
**extra_channel_mrc** | **float** | Monthly price per extra channel; null when channels cannot be added. | [optional]
**included_features** | **string[]** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
