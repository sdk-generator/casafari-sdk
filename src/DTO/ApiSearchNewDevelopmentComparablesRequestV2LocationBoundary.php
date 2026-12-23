<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\ApiSearchNewDevelopmentComparablesRequestV2LocationBoundaryPolygon;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesRequestV2LocationBoundary extends DTO
{
    public ApiSearchNewDevelopmentComparablesRequestV2LocationBoundaryCircle $circle;

    #[Items(min: 4)]
    public ApiSearchNewDevelopmentComparablesRequestV2LocationBoundaryPolygon $polygon;
}
