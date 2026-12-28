<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiPriceDistributionUnitResponseSchema extends DTO
{
    #[Required]
    public bool $is_mean;

    #[Required]
    public int $lower_bound;

    #[Required]
    public int $properties_count;

    #[Required, NullableField]
    public ?int $upper_bound;
}
