<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class EstimatedPrices extends DTO
{
    #[Required]
    public int $fair_market_price;

    #[Required]
    public float $fair_market_price_per_sqm;

    #[Required]
    public int $fast_sell_price;

    #[Required]
    public float $fast_sell_price_per_sqm;

    #[Required]
    public int $out_of_market_price;

    #[Required]
    public float $out_of_market_price_per_sqm;
}
