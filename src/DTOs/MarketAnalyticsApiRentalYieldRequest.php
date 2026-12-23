<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Enums\{
    MarketAnalyticsApiEstateTypeGroupEnum, MarketAnalyticsApiInternalConditionEnum,
    MarketAnalyticsApiInternalEstateTypeEnum
};
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiRentalYieldRequest extends DTO
{
    #[Required, Range(min: -1.0)]
    public int $bedrooms;

    #[Required]
    public MarketAnalyticsApiInternalConditionEnum $condition_type;

    #[Required]
    public int $construction_year;

    #[Required]
    public MarketAnalyticsApiGeoPoint $coordinates;

    #[Required]
    public int $country_id;

    #[Required, Range(min: 0.05, max: 5.0)]
    public float $distance;

    public ?int $property_id_to_exclude;

    #[Required, Range(min: 0.0)]
    public int $rooms;

    #[Required, Range(min: 1.0)]
    public int $sale_price;

    #[Required, Range(min: 1.0)]
    public int $total_area;

    #[Required]
    public MarketAnalyticsApiEstateTypeGroupEnum $type_group;

    #[Required]
    public MarketAnalyticsApiInternalEstateTypeEnum $type_id;
}
