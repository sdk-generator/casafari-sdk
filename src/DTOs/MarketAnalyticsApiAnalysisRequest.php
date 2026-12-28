<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\MarketAnalyticsApiAnalysisRequest\{
    Conditions, Directions, EnergyRatings, Floors, Orientations, Types, Views
};
use \CasafariSDK\DTOs\MarketAnalyticsApi\Ranges\{
    IntRangeSchema1, IntRangeSchema2, IntRangeSchema3, IntRangeSchema4, IntRangeSchema5, IntRangeSchema6,
    IntRangeSchema7
};
use \CasafariSDK\Enums\MarketAnalyticsApiBusinessTypeEnum;
use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiAnalysisRequest extends DTO
{
    public ?IntRangeSchema4 $bathrooms_range;

    public ?IntRangeSchema3 $bedrooms_range;

    #[Required]
    public MarketAnalyticsApiBusinessTypeEnum $business_type;

    public ?MarketAnalyticsApiCharacteristicsRequestSchema $characteristics;

    #[Length(min: 1), NullableField]
    public ?Conditions $conditions;

    public ?IntRangeSchema7 $construction_year_range;

    #[Required]
    public MarketAnalyticsApiLocationBoundarySchema $custom_location_boundary;

    #[Length(min: 1), NullableField]
    public ?Directions $directions;

    #[Length(min: 1), NullableField]
    public ?EnergyRatings $energy_ratings;

    #[Length(min: 1), NullableField]
    public ?Floors $floors;

    #[Length(min: 1), NullableField]
    public ?Orientations $orientations;

    public ?IntRangeSchema6 $plot_area_range;

    public ?IntRangeSchema1 $price_range;

    public ?IntRangeSchema2 $rooms_range;

    public ?IntRangeSchema5 $total_area_range;

    #[Required, Length(min: 1)]
    public Types $types;

    #[Length(min: 1), NullableField]
    public ?Views $views;
}
