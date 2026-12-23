<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    MarketAnalyticsApiBedroomsDistributionRequestSchemaConditions,
    MarketAnalyticsApiBedroomsDistributionRequestSchemaTypes
};
use \CasafariSDK\DTOs\MarketAnalyticsApi\Ranges\{
    IntRangeSchema10, IntRangeSchema12, IntRangeSchema13, IntRangeSchema14, IntRangeSchema15, IntRangeSchema16,
    IntRangeSchema8, IntRangeSchema9
};
use \CasafariSDK\Enums\MarketAnalyticsApiBusinessTypeEnum;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiBedroomsDistributionRequestSchema extends DTO
{
    public bool $auction;

    public bool $bank;

    public ?IntRangeSchema12 $bathrooms_range;

    public ?IntRangeSchema16 $bedrooms_range;

    #[Required]
    public MarketAnalyticsApiBusinessTypeEnum $business_type;

    public ?MarketAnalyticsApiCharacteristicsRequestSchema $characteristics;

    #[Items(min: 1)]
    public MarketAnalyticsApiBedroomsDistributionRequestSchemaConditions $conditions;

    public ?IntRangeSchema15 $construction_year_range;

    #[Required]
    public MarketAnalyticsApiLocationBoundarySchema $custom_location_boundary;

    public bool $exclude_outliers;

    public ?IntRangeSchema14 $plot_area_range;

    public ?IntRangeSchema9 $price_per_sqm_range;

    public ?IntRangeSchema8 $price_range;

    public bool $private;

    public ?IntRangeSchema10 $rooms_range;

    public ?IntRangeSchema13 $total_area_range;

    #[Required, Items(min: 1)]
    public MarketAnalyticsApiBedroomsDistributionRequestSchemaTypes $types;
}
