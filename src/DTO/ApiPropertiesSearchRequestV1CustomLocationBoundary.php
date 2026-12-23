<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchRequestV1CustomLocationBoundaryPolygon,
    ApiPropertiesSearchRequestV1CustomLocationBoundaryPolygons
};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchRequestV1CustomLocationBoundary extends DTO
{
    public ApiPropertiesSearchRequestV1CustomLocationBoundaryCircle $circle;

    #[Items(min: 4)]
    public ApiPropertiesSearchRequestV1CustomLocationBoundaryPolygon $polygon;

    #[Items(max: 4)]
    public ApiPropertiesSearchRequestV1CustomLocationBoundaryPolygons $polygons;
}
