<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{NullableField, Range};
use \SDKRuntime\Models\DTO;

final class AlertsApisrcStructuresSchemasRangesIntRangeSchema2 extends DTO
{
    #[Range(min: 1.0, max: 2147483647.0), NullableField]
    public ?int $max;

    #[Range(min: 1.0, max: 2147483647.0), NullableField]
    public ?int $min;
}
