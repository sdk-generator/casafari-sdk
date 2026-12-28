<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Gap extends DTO
{
    #[Required, NullableField]
    public ?float $difference_per_sqm;

    #[Required, NullableField]
    public ?float $difference_percent;

    #[Required, NullableField]
    public ?float $new_development_average_price_per_sqm;

    #[Required]
    public int $new_development_comparables_count;

    #[Required]
    public string $observation;

    #[Required, NullableField]
    public ?float $resale_average_price_per_sqm;

    #[Required]
    public int $resale_comparables_count;
}
