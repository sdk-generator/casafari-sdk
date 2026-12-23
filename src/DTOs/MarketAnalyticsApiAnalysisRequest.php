<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    MarketAnalyticsApiAnalysisRequestConditions, MarketAnalyticsApiAnalysisRequestDirections,
    MarketAnalyticsApiAnalysisRequestEnergyRatings, MarketAnalyticsApiAnalysisRequestFloors,
    MarketAnalyticsApiAnalysisRequestOrientations, MarketAnalyticsApiAnalysisRequestTypes,
    MarketAnalyticsApiAnalysisRequestViews
};
use \CasafariSDK\DTOs\MarketAnalyticsApi\Ranges\{
    IntRangeSchema1, IntRangeSchema2, IntRangeSchema3, IntRangeSchema4, IntRangeSchema5, IntRangeSchema6,
    IntRangeSchema7
};
use \CasafariSDK\Enums\MarketAnalyticsApiBusinessTypeEnum;
use \SDKRuntime\Attributes\{Items, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiAnalysisRequest extends DTO
{
    public ?IntRangeSchema4 $bathrooms_range;

    public ?IntRangeSchema3 $bedrooms_range;

    #[Required]
    public MarketAnalyticsApiBusinessTypeEnum $business_type;

    public ?MarketAnalyticsApiCharacteristicsRequestSchema $characteristics;

    #[Items(min: 1), NullableField]
    public ?MarketAnalyticsApiAnalysisRequestConditions $conditions;

    public ?IntRangeSchema7 $construction_year_range;

    #[Required]
    public MarketAnalyticsApiLocationBoundarySchema $custom_location_boundary;

    #[Items(min: 1), NullableField]
    public ?MarketAnalyticsApiAnalysisRequestDirections $directions;

    #[Items(min: 1), NullableField]
    public ?MarketAnalyticsApiAnalysisRequestEnergyRatings $energy_ratings;

    #[Items(min: 1), NullableField]
    public ?MarketAnalyticsApiAnalysisRequestFloors $floors;

    #[Items(min: 1), NullableField]
    public ?MarketAnalyticsApiAnalysisRequestOrientations $orientations;

    public ?IntRangeSchema6 $plot_area_range;

    public ?IntRangeSchema1 $price_range;

    public ?IntRangeSchema2 $rooms_range;

    public ?IntRangeSchema5 $total_area_range;

    #[Required, Items(min: 1)]
    public MarketAnalyticsApiAnalysisRequestTypes $types;

    #[Items(min: 1), NullableField]
    public ?MarketAnalyticsApiAnalysisRequestViews $views;
}
