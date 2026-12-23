<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    ApiSearchComparablesRequestV2ComparablesTypes, ApiSearchComparablesRequestV2Directions,
    ApiSearchComparablesRequestV2EnergyCertificates, ApiSearchComparablesRequestV2EnergyRatings,
    ApiSearchComparablesRequestV2Floors, ApiSearchComparablesRequestV2Views, Integers, Strings
};
use \CasafariSDK\DTOs\ApiSearchComparablesRequestV2\{Characteristics, Coordinates, LocationBoundary, TargetPoint};
use \CasafariSDK\Enums\{
    BusinessType, ComparablesType, Condition, Direction, EnergyCertificate, Floor, Operation, Orientation, PropertyType,
    View
};
use \SDKRuntime\Attributes\{Format, NullableField, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesRequestV2 extends DTO
{
    #[Range(min: 1.0, max: 15000.0)]
    public int $bathrooms;

    #[Range(min: 0.0, max: 15000.0)]
    public int $bedrooms;

    public BusinessType $business_type;

    public Characteristics $characteristics;

    #[Required, Range(min: 1.0, max: 50.0)]
    public int $comparables_count;

    public ComparablesType $comparables_type;

    #[Required]
    public ApiSearchComparablesRequestV2ComparablesTypes $comparables_types;

    public Condition $condition;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year;

    public Coordinates $coordinates;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_from;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_to;

    public Direction $direction;

    public ApiSearchComparablesRequestV2Directions $directions;

    #[Range(min: 0.05, max: 50.0)]
    public float $distance;

    public EnergyCertificate $energy_certificate;

    public ApiSearchComparablesRequestV2EnergyCertificates $energy_certificates;

    public ApiSearchComparablesRequestV2EnergyRatings $energy_ratings;

    public bool $exclude_outliers;

    public Floor $floor;

    public Integers $floor_number;

    public ApiSearchComparablesRequestV2Floors $floors;

    #[Required]
    public LocationBoundary $location_boundary;

    #[Range(min: 1.0, max: 2147483647.0)]
    public int $max_price;

    #[Range(min: 0.0, max: 2147483647.0)]
    public int $min_price;

    #[Required]
    public Operation $operation;

    public Orientation $orientation;

    #[Range(min: 20.0, max: 10000000.0)]
    public int $plot_area;

    public PropertyType $property_type;

    #[Range(min: 0.0, max: 15000.0)]
    public int $rooms;

    #[Format('date'), NullableField]
    public ?string $sold_or_rented_after;

    public TargetPoint $target_point;

    #[Range(min: 5.0, max: 10000000.0)]
    public int $total_area;

    public View $view;

    public ApiSearchComparablesRequestV2Views $views;

    public Strings $with_agencies;

    public Strings $without_agencies;
}
