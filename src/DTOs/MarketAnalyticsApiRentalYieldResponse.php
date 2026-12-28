<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Integers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiRentalYieldResponse extends DTO
{
    #[Required]
    public float $average_rent_price;

    #[Required]
    public int $properties_count;

    #[Required]
    public Integers $property_ids;

    #[Required]
    public float $rental_yield;

    #[Required]
    public int $sale_price;
}
