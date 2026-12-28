<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchRequestV2;

use \CasafariSDK\Collections\ApiPropertiesSearchRequestV2\CustomLocationBoundary\{Polygon, Polygons};
use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV2\CustomLocationBoundary\Circle;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CustomLocationBoundary extends DTO
{
    public Circle $circle;

    #[Length(min: 4)]
    public Polygon $polygon;

    #[Length(max: 4)]
    public Polygons $polygons;
}
