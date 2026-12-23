<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiPriceEvolution extends DTO
{
    #[Required]
    public MarketAnalyticsApiStatisticsByMonths $avg_price;

    #[Required]
    public MarketAnalyticsApiStatisticsByMonths $avg_price_per_sqm;
}
