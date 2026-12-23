<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\ApiSearchComparablesRequestV1LocationBoundaryPolygon;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesRequestV1LocationBoundary extends DTO
{
    public ApiSearchComparablesRequestV1LocationBoundaryCircle $circle;

    #[Items(min: 4)]
    public ApiSearchComparablesRequestV1LocationBoundaryPolygon $polygon;
}
