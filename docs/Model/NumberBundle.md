# NumberBundle

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**key** | **string** |  | [optional]
**name** | **string** |  | [optional]
**category_id** | **string** |  | [optional]
**included_minutes** | **int** |  | [optional]
**monthly_mrc** | **float** |  | [optional]
**overage_per_minute** | **float** | Price per extra minute after the included minutes, for callers in the number&#39;s own country. | [optional]
**caller_country_rates** | [**\ParInfinity\Model\CallerCountryRate[]**](CallerCountryRate.md) | Rates per extra minute, after the included minutes, for callers from other countries than the number&#39;s own, lowest rate first. Callers in the number&#39;s own country pay overage_per_minute, and so do callers from a country that is not listed when no entry holds \&quot;other\&quot;. Fixed when the number was ordered; left out for numbers ordered before these rates were published. | [optional]
**commitment_months** | **int** |  | [optional]
**commitment_start** | **string** |  | [optional]
**commitment_end** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
