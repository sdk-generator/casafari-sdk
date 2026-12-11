<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApi;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\MarketAnalyticsApi\GeoPoint> */
final class GeoPointArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\MarketAnalyticsApi\GeoPoint::class;
}
