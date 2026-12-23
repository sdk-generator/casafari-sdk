<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    MarketAnalyticsApiHeatMapRequestSchemaConditions, MarketAnalyticsApiHeatMapRequestSchemaTypes
};
use \CasafariSDK\DTOs\MarketAnalyticsApi\Ranges\{
    DateRangeSchema3, IntRangeSchema10, IntRangeSchema11, IntRangeSchema12, IntRangeSchema13, IntRangeSchema14,
    IntRangeSchema15, IntRangeSchema8, IntRangeSchema9
};
use \CasafariSDK\Enums\{MarketAnalyticsApiBusinessTypeEnum, MarketAnalyticsApiDataPointEnum};
use \SDKRuntime\Attributes\{Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiHeatMapRequestSchema extends DTO
{
    public bool $auction;

    public bool $bank;

    public ?IntRangeSchema12 $bathrooms_range;

    public ?IntRangeSchema11 $bedrooms_range;

    #[Required]
    public MarketAnalyticsApiBusinessTypeEnum $business_type;

    public ?MarketAnalyticsApiCharacteristicsRequestSchema $characteristics;

    #[Items(min: 1)]
    public MarketAnalyticsApiHeatMapRequestSchemaConditions $conditions;

    public ?IntRangeSchema15 $construction_year_range;

    #[Required]
    public MarketAnalyticsApiDataPointEnum $data_point;

    #[Required]
    public DateRangeSchema3 $date_range;

    public bool $exclude_outliers;

    #[Required, Range(min: 1.0, max: 2147483647.0)]
    public int $location_id;

    public ?IntRangeSchema14 $plot_area_range;

    public ?IntRangeSchema9 $price_per_sqm_range;

    public ?IntRangeSchema8 $price_range;

    public bool $private;

    public ?IntRangeSchema10 $rooms_range;

    public ?IntRangeSchema13 $total_area_range;

    #[Required, Items(min: 1)]
    public MarketAnalyticsApiHeatMapRequestSchemaTypes $types;
}
