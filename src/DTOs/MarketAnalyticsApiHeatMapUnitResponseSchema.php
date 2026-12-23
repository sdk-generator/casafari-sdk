<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiHeatMapUnitResponseSchema extends DTO
{
    #[Required]
    public int $location_id;

    #[Required]
    public string $location_name;

    #[Required, NullableField]
    public ?float $value;
}
