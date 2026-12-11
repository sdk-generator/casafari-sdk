<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApi\TimeSeriesUnit;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\MarketAnalyticsApi\TimeSeriesUnit\ResponseSchema> */
final class ResponseSchemaArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\MarketAnalyticsApi\TimeSeriesUnit\ResponseSchema::class;
}
