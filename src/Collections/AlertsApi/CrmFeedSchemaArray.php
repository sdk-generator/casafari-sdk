<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApi;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\AlertsApi\CrmFeedSchema> */
final class CrmFeedSchemaArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\AlertsApi\CrmFeedSchema::class;
}
