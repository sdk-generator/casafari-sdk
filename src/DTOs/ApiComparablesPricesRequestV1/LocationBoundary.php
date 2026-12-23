<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiComparablesPricesRequestV1;

use \CasafariSDK\Collections\ApiComparablesPricesRequestV1LocationBoundaryPolygon;
use \CasafariSDK\DTOs\ApiComparablesPricesRequestV1\LocationBoundary\Circle;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class LocationBoundary extends DTO
{
    public Circle $circle;

    #[Items(min: 4)]
    public ApiComparablesPricesRequestV1LocationBoundaryPolygon $polygon;
}
