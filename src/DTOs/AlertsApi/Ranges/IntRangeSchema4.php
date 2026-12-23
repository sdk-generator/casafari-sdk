<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\AlertsApi\Ranges;

use \SDKRuntime\Attributes\{NullableField, Range};
use \SDKRuntime\Models\DTO;

final class IntRangeSchema4 extends DTO
{
    #[Range(min: 0.0, max: 15000.0), NullableField]
    public ?int $max;

    #[Range(min: 0.0, max: 15000.0), NullableField]
    public ?int $min;
}
