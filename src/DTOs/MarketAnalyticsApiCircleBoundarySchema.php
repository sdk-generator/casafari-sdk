<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiCircleBoundarySchema extends DTO
{
    #[Required, Range(min: 50.0, max: 50000.0)]
    public int $distance;

    #[Required]
    public MarketAnalyticsApiGeoPoint $target_point;
}
