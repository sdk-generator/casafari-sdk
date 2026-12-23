<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiPropertiesDistributionUnit extends DTO
{
    #[Required]
    public MarketAnalyticsApiGeoPoint $coordinates;

    #[Required]
    public int $location_id;

    #[Required]
    public int $price;

    #[Required]
    public float $price_per_sqm;

    #[Required]
    public int $property_id;

    #[Required]
    public int $property_unit_id;
}
