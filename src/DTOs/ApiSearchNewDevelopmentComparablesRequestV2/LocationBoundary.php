<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesRequestV2;

use \CasafariSDK\Collections\ApiSearchNewDevelopmentComparablesRequestV2LocationBoundaryPolygon;
use \CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesRequestV2\LocationBoundary\Circle;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class LocationBoundary extends DTO
{
    public Circle $circle;

    #[Items(min: 4)]
    public ApiSearchNewDevelopmentComparablesRequestV2LocationBoundaryPolygon $polygon;
}
