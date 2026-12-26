# VoiceCallRecord

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**detected_callerid** | **string** | Caller number. Present on normalized current and legacy records. | [optional]
**caller** | **string** | Caller number on records that have not been normalized. | [optional]
**in_callee** | **string** | Called number. Present on normalized current and legacy records. | [optional]
**callee** | **string** | Called number on records that have not been normalized. | [optional]
**src_ip** | **string** | IP address on your side of the call. Empty when not known. | [optional]
**client_ip** | **string** | Same as &#x60;src_ip&#x60; (legacy voice accounts only). | [optional]
**codec** | **string** |  | [optional]
**client** | **string** |  | [optional]
**client_account** | **string** |  | [optional]
**country_code** | **string** |  | [optional]
**area_code** | **string** |  | [optional]
**areacode_legacy** | **string** | Legacy form of &#x60;area_code&#x60;. | [optional]
**country** | **string** |  | [optional]
**start_time** | **\DateTime** |  | [optional]
**answer_time** | **\DateTime** |  | [optional]
**end_time** | **\DateTime** |  | [optional]
**call_duration** | **float** |  | [optional]
**client_charged_duration** | **float** |  | [optional]
**client_charges** | **float** |  | [optional]
**extension** | **string** |  | [optional]
**fail_reason** | **mixed** |  | [optional]
**termination_reason** | **mixed** |  | [optional]
**hangup_side** | **string** |  | [optional]
**direction** | **string** |  | [optional]
**call_direction** | **string** |  | [optional]
**callee_type** | **mixed** |  | [optional]
**call_id** | **string** | Switch call ID (current voice accounts). Use it with &#x60;GET /call/recording/{call_id}/&#x60; to download the call&#39;s recording. | [optional]
**recording** | **bool** | &#x60;true&#x60; if the call was recorded (an answered call on your PBX). Download it with &#x60;GET /call/recording/{call_id}/&#x60;; right after the call it may answer \&quot;Recording not ready yet\&quot; for a few seconds. Always &#x60;false&#x60; for legacy voice accounts. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
