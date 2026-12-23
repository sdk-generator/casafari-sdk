<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchRequestV2CustomLocationBoundaryPolygon,
    ApiPropertiesSearchRequestV2CustomLocationBoundaryPolygons
};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchRequestV2CustomLocationBoundary extends DTO
{
    public ApiPropertiesSearchRequestV2CustomLocationBoundaryCircle $circle;

    #[Items(min: 4)]
    public ApiPropertiesSearchRequestV2CustomLocationBoundaryPolygon $polygon;

    #[Items(max: 4)]
    public ApiPropertiesSearchRequestV2CustomLocationBoundaryPolygons $polygons;
}
