<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiBedroomsDistributionUnitResponseSchema extends DTO
{
    #[Required]
    public float $average_price;

    #[Required]
    public float $average_price_per_sqm;

    #[Required]
    public string $bedrooms;

    #[Required]
    public int $properties_count;
}
