<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    ApiSearchComparablesRequestV1ComparablesTypes, ApiSearchComparablesRequestV1Directions,
    ApiSearchComparablesRequestV1EnergyCertificates, ApiSearchComparablesRequestV1EnergyRatings,
    ApiSearchComparablesRequestV1Floors, ApiSearchComparablesRequestV1Views, Integers, Strings
};
use \CasafariSDK\DTOs\ApiSearchComparablesRequestV1\{Characteristics, Coordinates, LocationBoundary, TargetPoint};
use \CasafariSDK\Enums\{
    ApiSearchComparablesRequestV1BusinessType, ApiSearchComparablesRequestV1ComparablesType,
    ApiSearchComparablesRequestV1Condition, ApiSearchComparablesRequestV1Direction,
    ApiSearchComparablesRequestV1EnergyCertificate, ApiSearchComparablesRequestV1Floor,
    ApiSearchComparablesRequestV1Operation, ApiSearchComparablesRequestV1Orientation,
    ApiSearchComparablesRequestV1PropertyType, ApiSearchComparablesRequestV1View
};
use \SDKRuntime\Attributes\{Format, NullableField, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesRequestV1 extends DTO
{
    #[Range(min: 1.0, max: 15000.0)]
    public int $bathrooms;

    #[Range(min: 0.0, max: 15000.0)]
    public int $bedrooms;

    public ApiSearchComparablesRequestV1BusinessType $business_type;

    public Characteristics $characteristics;

    #[Required, Range(min: 1.0, max: 50.0)]
    public int $comparables_count;

    public ApiSearchComparablesRequestV1ComparablesType $comparables_type;

    #[Required]
    public ApiSearchComparablesRequestV1ComparablesTypes $comparables_types;

    public ApiSearchComparablesRequestV1Condition $condition;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year;

    public Coordinates $coordinates;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_from;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_to;

    public ApiSearchComparablesRequestV1Direction $direction;

    public ApiSearchComparablesRequestV1Directions $directions;

    #[Range(min: 0.05, max: 50.0)]
    public float $distance;

    public ApiSearchComparablesRequestV1EnergyCertificate $energy_certificate;

    public ApiSearchComparablesRequestV1EnergyCertificates $energy_certificates;

    public ApiSearchComparablesRequestV1EnergyRatings $energy_ratings;

    public bool $exclude_outliers;

    public ApiSearchComparablesRequestV1Floor $floor;

    public Integers $floor_number;

    public ApiSearchComparablesRequestV1Floors $floors;

    #[Required]
    public LocationBoundary $location_boundary;

    #[Range(min: 1.0, max: 2147483647.0)]
    public int $max_price;

    #[Range(min: 0.0, max: 2147483647.0)]
    public int $min_price;

    #[Required]
    public ApiSearchComparablesRequestV1Operation $operation;

    public ApiSearchComparablesRequestV1Orientation $orientation;

    #[Range(min: 20.0, max: 10000000.0)]
    public int $plot_area;

    public ApiSearchComparablesRequestV1PropertyType $property_type;

    #[Range(min: 0.0, max: 15000.0)]
    public int $rooms;

    #[Format('date'), NullableField]
    public ?string $sold_or_rented_after;

    public TargetPoint $target_point;

    #[Range(min: 5.0, max: 10000000.0)]
    public int $total_area;

    public ApiSearchComparablesRequestV1View $view;

    public ApiSearchComparablesRequestV1Views $views;

    public Strings $with_agencies;

    public Strings $without_agencies;
}
