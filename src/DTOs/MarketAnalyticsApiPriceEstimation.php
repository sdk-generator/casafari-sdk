<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiPriceEstimation extends DTO
{
    #[Required]
    public int $fast_market_price;

    #[Required]
    public int $out_of_market_price;
}
