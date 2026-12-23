<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    MarketAnalyticsApiTimeSeriesRequestSchemaConditions, MarketAnalyticsApiTimeSeriesRequestSchemaTypes
};
use \CasafariSDK\Enums\{
    MarketAnalyticsApiBusinessTypeEnum, MarketAnalyticsApiDataPointEnum, MarketAnalyticsApiDataPointIntervalEnum
};
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiTimeSeriesRequestSchema extends DTO
{
    public bool $auction;

    public bool $bank;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema12 $bathrooms_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema11 $bedrooms_range;

    #[Required]
    public MarketAnalyticsApiBusinessTypeEnum $business_type;

    public ?MarketAnalyticsApiCharacteristicsRequestSchema $characteristics;

    #[Items(min: 1)]
    public MarketAnalyticsApiTimeSeriesRequestSchemaConditions $conditions;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema15 $construction_year_range;

    #[Required]
    public MarketAnalyticsApiLocationBoundarySchema $custom_location_boundary;

    #[Required]
    public MarketAnalyticsApiDataPointEnum $data_point;

    #[Required]
    public MarketAnalyticsApiDataPointIntervalEnum $date_interval;

    #[Required]
    public MarketAnalyticsApiapiSchemaRangesDateRangeSchema2 $date_range;

    public bool $exclude_outliers;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema14 $plot_area_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema9 $price_per_sqm_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema8 $price_range;

    public bool $private;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema10 $rooms_range;

    public ?MarketAnalyticsApiapiSchemaRangesIntRangeSchema13 $total_area_range;

    #[Required, Items(min: 1)]
    public MarketAnalyticsApiTimeSeriesRequestSchemaTypes $types;
}
