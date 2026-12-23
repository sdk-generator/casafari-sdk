<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchRequestV2CustomLocationBoundaryCircle extends DTO
{
    #[Range(min: 0.05, max: 50.0)]
    public float $distance;

    #[Required]
    public ApiPropertiesSearchRequestV2CustomLocationBoundaryCircleTargetPoint $target_point;
}
