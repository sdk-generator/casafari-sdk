<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApi;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\MarketAnalyticsApi\ValidationError> */
final class ValidationErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\MarketAnalyticsApi\ValidationError::class;
}
