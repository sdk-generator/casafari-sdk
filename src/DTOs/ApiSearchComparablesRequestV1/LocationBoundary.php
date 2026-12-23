<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchComparablesRequestV1;

use \CasafariSDK\Collections\ApiSearchComparablesRequestV1LocationBoundaryPolygon;
use \CasafariSDK\DTOs\ApiSearchComparablesRequestV1\LocationBoundary\Circle;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class LocationBoundary extends DTO
{
    public Circle $circle;

    #[Items(min: 4)]
    public ApiSearchComparablesRequestV1LocationBoundaryPolygon $polygon;
}
