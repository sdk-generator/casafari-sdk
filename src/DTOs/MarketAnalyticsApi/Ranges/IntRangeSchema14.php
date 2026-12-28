<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\MarketAnalyticsApi\Ranges;

use \SDKRuntime\Attributes\{NullableField, Range};
use \SDKRuntime\Models\DTO;

final class IntRangeSchema14 extends DTO
{
    #[Range(min: 1.0, max: 1000000.0), NullableField]
    public ?int $max;

    #[Range(min: 1.0, max: 1000000.0), NullableField]
    public ?int $min;
}
