<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\ApiComparablesPricesRequestV1LocationBoundaryPolygon;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class ApiComparablesPricesRequestV1LocationBoundary extends DTO
{
    public ApiComparablesPricesRequestV1LocationBoundaryCircle $circle;

    #[Items(min: 4)]
    public ApiComparablesPricesRequestV1LocationBoundaryPolygon $polygon;
}
