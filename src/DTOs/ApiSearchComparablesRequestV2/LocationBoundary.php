<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchComparablesRequestV2;

use \CasafariSDK\Collections\ApiSearchComparablesRequestV2LocationBoundaryPolygon;
use \CasafariSDK\DTOs\ApiSearchComparablesRequestV2\LocationBoundary\Circle;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class LocationBoundary extends DTO
{
    public Circle $circle;

    #[Items(min: 4)]
    public ApiSearchComparablesRequestV2LocationBoundaryPolygon $polygon;
}
