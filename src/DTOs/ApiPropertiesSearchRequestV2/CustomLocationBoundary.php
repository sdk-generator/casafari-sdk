<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchRequestV2;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchRequestV2CustomLocationBoundaryPolygon,
    ApiPropertiesSearchRequestV2CustomLocationBoundaryPolygons
};
use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV2\CustomLocationBoundary\Circle;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class CustomLocationBoundary extends DTO
{
    public Circle $circle;

    #[Items(min: 4)]
    public ApiPropertiesSearchRequestV2CustomLocationBoundaryPolygon $polygon;

    #[Items(max: 4)]
    public ApiPropertiesSearchRequestV2CustomLocationBoundaryPolygons $polygons;
}
