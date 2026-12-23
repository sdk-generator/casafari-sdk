<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchRequestV1\CustomLocationBoundary;

use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV1\CustomLocationBoundary\Circle\TargetPoint;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Circle extends DTO
{
    #[Range(min: 0.05, max: 50.0)]
    public float $distance;

    #[Required]
    public TargetPoint $target_point;
}
