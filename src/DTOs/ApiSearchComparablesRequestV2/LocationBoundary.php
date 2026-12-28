<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchComparablesRequestV2;

use \CasafariSDK\Collections\ApiSearchComparablesRequestV2\LocationBoundary\Polygon;
use \CasafariSDK\DTOs\ApiSearchComparablesRequestV2\LocationBoundary\Circle;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class LocationBoundary extends DTO
{
    public Circle $circle;

    #[Length(min: 4)]
    public Polygon $polygon;
}
