<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{NullableField, Range};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiapiSchemaRangesIntRangeSchema11 extends DTO
{
    #[Range(min: 0.0, max: 15000.0), NullableField]
    public ?int $max;

    #[Range(min: 0.0, max: 15000.0), NullableField]
    public ?int $min;
}
