<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    ApiSearchNewDevelopmentComparablesRequestV2ComparablesTypes, ApiSearchNewDevelopmentComparablesRequestV2Directions,
    ApiSearchNewDevelopmentComparablesRequestV2EnergyRatings, ApiSearchNewDevelopmentComparablesRequestV2Floors,
    ApiSearchNewDevelopmentComparablesRequestV2Views, Integers, Strings
};
use \CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesRequestV2\{Characteristics, LocationBoundary};
use \CasafariSDK\Enums\ApiSearchNewDevelopmentComparablesRequestV2Orientation;
use \SDKRuntime\Attributes\{Format, NullableField, Range, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesRequestV2 extends DTO
{
    #[Range(min: 1.0, max: 15000.0)]
    public int $bathrooms;

    #[Range(min: 0.0, max: 15000.0)]
    public int $bedrooms;

    public Characteristics $characteristics;

    #[Required, Range(min: 1.0, max: 50.0)]
    public int $comparables_count;

    #[Required]
    public ApiSearchNewDevelopmentComparablesRequestV2ComparablesTypes $comparables_types;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_from;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_to;

    public ApiSearchNewDevelopmentComparablesRequestV2Directions $directions;

    public ApiSearchNewDevelopmentComparablesRequestV2EnergyRatings $energy_ratings;

    public bool $exclude_outliers;

    public Integers $floor_number;

    public ApiSearchNewDevelopmentComparablesRequestV2Floors $floors;

    public bool $include_gap;

    #[Required]
    public LocationBoundary $location_boundary;

    #[Range(min: 1.0, max: 2147483647.0)]
    public int $max_price;

    #[Range(min: 0.0, max: 2147483647.0)]
    public int $min_price;

    #[Wire('operation')]
    public const string OPERATION = 'sale';

    public ApiSearchNewDevelopmentComparablesRequestV2Orientation $orientation;

    #[Range(min: 20.0, max: 10000000.0)]
    public int $plot_area;

    #[Range(min: 0.0, max: 15000.0)]
    public int $rooms;

    #[Format('date'), NullableField]
    public ?string $sold_or_rented_after;

    #[Range(min: 5.0, max: 10000000.0)]
    public int $total_area;

    public ApiSearchNewDevelopmentComparablesRequestV2Views $views;

    public Strings $with_agencies;

    public Strings $without_agencies;
}
