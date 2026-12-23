<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{Integers, MarketAnalyticsApiLocationBoundarySchemaPolygon};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiLocationBoundarySchema extends DTO
{
    public MarketAnalyticsApiCircleBoundarySchema $circle;

    #[Items(min: 1, max: 10)]
    public Integers $location_ids;

    #[Items(min: 4)]
    public MarketAnalyticsApiLocationBoundarySchemaPolygon $polygon;
}
