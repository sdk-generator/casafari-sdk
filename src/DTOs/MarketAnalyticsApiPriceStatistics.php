<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiPriceStatistics extends DTO
{
    #[Required]
    public int $average_price;

    #[Required]
    public int $average_price_per_sqm;
}
