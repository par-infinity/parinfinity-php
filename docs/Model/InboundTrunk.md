# InboundTrunk

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**trunk_id** | **string** |  | [optional]
**label** | **string** |  | [optional]
**destinations** | [**\ParInfinity\Model\InboundTrunkDestination[]**](InboundTrunkDestination.md) |  | [optional]
**transport** | **string** |  | [optional]
**strip** | **int** | Leading digits removed from the called number (0-10). | [optional]
**prefix** | **string** | Digits added before the called number (up to 10 of 0-9 + | [optional]
**suffix** | **string** | Digits added after the called number. | [optional]
**rewrite_applied** | **bool** | false while the transport / strip / prefix / suffix are saved but not yet applied by our switch (calls then go over UDP with the number unchanged). | [optional]
**numbers** | **int** | Numbers forwarding to this trunk. | [optional]
**created_at** | **\DateTime** |  | [optional]
**updated_at** | **\DateTime** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
