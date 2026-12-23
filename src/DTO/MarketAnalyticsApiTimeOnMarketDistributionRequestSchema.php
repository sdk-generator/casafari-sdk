<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    MarketAnalyticsApiTimeOnMarketDistributionRequestSchemaConditions,
    MarketAnalyticsApiTimeOnMarketDistributionRequestSchemaTypes
};
use \CasafariSDK\Enums\MarketAnalyticsApiBusinessTypeEnum;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiTimeOnMarketDistributionRequestSchema extends DTO
{
    public bool $auction;

    public bool $bank;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema12 $bathrooms_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema11 $bedrooms_range;

    #[Required]
    public MarketAnalyticsApiBusinessTypeEnum $business_type;

    public ?MarketAnalyticsApiCharacteristicsRequestSchema $characteristics;

    #[Items(min: 1)]
    public MarketAnalyticsApiTimeOnMarketDistributionRequestSchemaConditions $conditions;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema15 $construction_year_range;

    #[Required]
    public MarketAnalyticsApiLocationBoundarySchema $custom_location_boundary;

    public MarketAnalyticsApiapiSchemaRangesDateRangeSchema1 $date_range;

    public bool $exclude_outliers;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema14 $plot_area_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema9 $price_per_sqm_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema8 $price_range;

    public bool $private;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema10 $rooms_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema13 $total_area_range;

    #[Required, Items(min: 1)]
    public MarketAnalyticsApiTimeOnMarketDistributionRequestSchemaTypes $types;
}
