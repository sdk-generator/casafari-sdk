<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiMarketMedianResponse extends DTO
{
    #[Required]
    public float $price_per_sqm_median;

    #[Required]
    public int $properties_count;
}
