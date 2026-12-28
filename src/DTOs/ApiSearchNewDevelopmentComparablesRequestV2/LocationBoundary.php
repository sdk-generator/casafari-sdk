<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesRequestV2;

use \CasafariSDK\Collections\ApiSearchNewDevelopmentComparablesRequestV2\LocationBoundary\Polygon;
use \CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesRequestV2\LocationBoundary\Circle;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class LocationBoundary extends DTO
{
    public Circle $circle;

    #[Length(min: 4)]
    public Polygon $polygon;
}
