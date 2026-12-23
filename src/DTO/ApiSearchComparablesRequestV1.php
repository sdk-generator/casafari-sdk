<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiSearchComparablesRequestV1ComparablesTypes, ApiSearchComparablesRequestV1Directions,
    ApiSearchComparablesRequestV1EnergyCertificates, ApiSearchComparablesRequestV1EnergyRatings,
    ApiSearchComparablesRequestV1Floors, ApiSearchComparablesRequestV1Views, Integers, Strings
};
use \CasafariSDK\Enums\{
    BusinessType, ComparablesType, Condition, Direction, EnergyCertificate, Floor, Operation, Orientation, PropertyType,
    View
};
use \SDKRuntime\Attributes\{Format, NullableField, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesRequestV1 extends DTO
{
    #[Range(min: 1.0, max: 15000.0)]
    public int $bathrooms;

    #[Range(min: 0.0, max: 15000.0)]
    public int $bedrooms;

    public BusinessType $business_type;

    public ApiSearchComparablesRequestV1Characteristics $characteristics;

    #[Required, Range(min: 1.0, max: 50.0)]
    public int $comparables_count;

    public ComparablesType $comparables_type;

    #[Required]
    public ApiSearchComparablesRequestV1ComparablesTypes $comparables_types;

    public Condition $condition;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year;

    public ApiSearchComparablesRequestV1Coordinates $coordinates;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_from;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_to;

    public Direction $direction;

    public ApiSearchComparablesRequestV1Directions $directions;

    #[Range(min: 0.05, max: 50.0)]
    public float $distance;

    public EnergyCertificate $energy_certificate;

    public ApiSearchComparablesRequestV1EnergyCertificates $energy_certificates;

    public ApiSearchComparablesRequestV1EnergyRatings $energy_ratings;

    public bool $exclude_outliers;

    public Floor $floor;

    public Integers $floor_number;

    public ApiSearchComparablesRequestV1Floors $floors;

    #[Required]
    public ApiSearchComparablesRequestV1LocationBoundary $location_boundary;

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

    public ApiSearchComparablesRequestV1TargetPoint $target_point;

    #[Range(min: 5.0, max: 10000000.0)]
    public int $total_area;

    public View $view;

    public ApiSearchComparablesRequestV1Views $views;

    public Strings $with_agencies;

    public Strings $without_agencies;
}
