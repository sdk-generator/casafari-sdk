<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{Integers, MarketAnalyticsApiGeoPointArray};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiLocationBoundarySchema extends DTO
{
    public MarketAnalyticsApiCircleBoundarySchema $circle;

    #[Length(min: 1, max: 10)]
    public Integers $location_ids;

    #[Length(min: 4)]
    public MarketAnalyticsApiGeoPointArray $polygon;
}
