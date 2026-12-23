<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\ApiSearchComparablesRequestV2LocationBoundaryPolygon;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesRequestV2LocationBoundary extends DTO
{
    public ApiSearchComparablesRequestV2LocationBoundaryCircle $circle;

    #[Items(min: 4)]
    public ApiSearchComparablesRequestV2LocationBoundaryPolygon $polygon;
}
