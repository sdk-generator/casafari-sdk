<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchRequestV1;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchRequestV1CustomLocationBoundaryPolygon,
    ApiPropertiesSearchRequestV1CustomLocationBoundaryPolygons
};
use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV1\CustomLocationBoundary\Circle;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class CustomLocationBoundary extends DTO
{
    public Circle $circle;

    #[Items(min: 4)]
    public ApiPropertiesSearchRequestV1CustomLocationBoundaryPolygon $polygon;

    #[Items(max: 4)]
    public ApiPropertiesSearchRequestV1CustomLocationBoundaryPolygons $polygons;
}
