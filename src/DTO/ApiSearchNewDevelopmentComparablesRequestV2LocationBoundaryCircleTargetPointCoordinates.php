<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesRequestV2LocationBoundaryCircleTargetPointCoordinates extends DTO
{
    #[Required, Range(min: -90.0, max: 90.0)]
    public float $latitude;

    #[Required, Range(min: -180.0, max: 180.0)]
    public float $longitude;
}
