<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    MarketAnalyticsApiHeatMapRequestSchemaConditions, MarketAnalyticsApiHeatMapRequestSchemaTypes
};
use \CasafariSDK\Enums\{MarketAnalyticsApiBusinessTypeEnum, MarketAnalyticsApiDataPointEnum};
use \SDKRuntime\Attributes\{Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiHeatMapRequestSchema extends DTO
{
    public bool $auction;

    public bool $bank;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema12 $bathrooms_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema11 $bedrooms_range;

    #[Required]
    public MarketAnalyticsApiBusinessTypeEnum $business_type;

    public ?MarketAnalyticsApiCharacteristicsRequestSchema $characteristics;

    #[Items(min: 1)]
    public MarketAnalyticsApiHeatMapRequestSchemaConditions $conditions;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema15 $construction_year_range;

    #[Required]
    public MarketAnalyticsApiDataPointEnum $data_point;

    #[Required]
    public MarketAnalyticsApiapiSchemaRangesDateRangeSchema3 $date_range;

    public bool $exclude_outliers;

    #[Required, Range(min: 1.0, max: 2147483647.0)]
    public int $location_id;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema14 $plot_area_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema9 $price_per_sqm_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema8 $price_range;

    public bool $private;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema10 $rooms_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema13 $total_area_range;

    #[Required, Items(min: 1)]
    public MarketAnalyticsApiHeatMapRequestSchemaTypes $types;
}
