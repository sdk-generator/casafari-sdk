<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchRequestV1;

use \CasafariSDK\Collections\ApiPropertiesSearchRequestV1\CustomLocationBoundary\{Polygon, Polygons};
use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV1\CustomLocationBoundary\Circle;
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
