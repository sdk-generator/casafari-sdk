<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApi\ValidationError;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\MarketAnalyticsApi\ValidationError\LocDTO> */
final class LocArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\MarketAnalyticsApi\ValidationError\LocDTO::class;
}
