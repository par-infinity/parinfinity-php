# CreateInboundTrunkRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**label** | **string** | 2 to 40 letters, numbers, spaces, _ . or -; unique in your account. |
**destinations** | **string[]** | 1 to 5 IPv4 addresses, each as \&quot;ip\&quot; or \&quot;ip:port\&quot; (5060 when no port is given). Calls are shared equally. Also accepted: one comma separated text, or objects with &#x60;ip&#x60; and &#x60;port&#x60;. |
**transport** | **string** |  | [optional] [default to 'udp']
**strip** | **int** |  | [optional] [default to 0]
**prefix** | **string** |  | [optional] [default to '']
**suffix** | **string** |  | [optional] [default to '']

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
