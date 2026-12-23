<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiTimeOnMarketDistributionUnitResponseSchema extends DTO
{
    #[Required]
    public int $days_on_market;

    #[Required]
    public int $lower_bound;

    #[Required]
    public float $months_on_market;

    #[Required]
    public int $properties_count;

    #[Required, NullableField]
    public ?int $upper_bound;
}
