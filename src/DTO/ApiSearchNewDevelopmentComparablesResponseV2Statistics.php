<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesResponseV2Statistics extends DTO
{
    #[Required]
    public float $average_listings_per_property;

    #[Required]
    public int $average_price;

    #[Required]
    public float $average_price_per_sqm;

    #[Required]
    public int $average_time_on_the_market;

    #[Required]
    public int $sold_or_rented_in_last_six_months;
}
