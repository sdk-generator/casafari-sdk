<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    ApiComparablesPricesRequestV1ComparablesTypes, ApiComparablesPricesRequestV1Directions,
    ApiComparablesPricesRequestV1EnergyCertificates, ApiComparablesPricesRequestV1EnergyRatings,
    ApiComparablesPricesRequestV1Floors, ApiComparablesPricesRequestV1Views, Integers, Strings
};
use \CasafariSDK\DTOs\ApiComparablesPricesRequestV1\{Characteristics, LocationBoundary, TargetPoint};
use \CasafariSDK\Enums\{
    ApiComparablesPricesRequestV1ComparablesType, ApiComparablesPricesRequestV1Condition,
    ApiComparablesPricesRequestV1EnergyCertificate, ApiComparablesPricesRequestV1Operation,
    ApiComparablesPricesRequestV1Orientation
};
use \SDKRuntime\Attributes\{Format, NullableField, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiComparablesPricesRequestV1 extends DTO
{
    #[Range(min: 1.0, max: 15000.0)]
    public int $bathrooms;

    #[Range(min: 0.0, max: 15000.0)]
    public int $bedrooms;

    public Characteristics $characteristics;

    #[Required, Range(min: 1.0, max: 50.0)]
    public int $comparables_count;

    public ApiComparablesPricesRequestV1ComparablesType $comparables_type;

    #[Required]
    public ApiComparablesPricesRequestV1ComparablesTypes $comparables_types;

    public ApiComparablesPricesRequestV1Condition $condition;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_from;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_to;

    public ApiComparablesPricesRequestV1Directions $directions;

    #[Range(min: 0.05, max: 50.0)]
    public float $distance;

    public ApiComparablesPricesRequestV1EnergyCertificate $energy_certificate;

    public ApiComparablesPricesRequestV1EnergyCertificates $energy_certificates;

    public ApiComparablesPricesRequestV1EnergyRatings $energy_ratings;

    public bool $exclude_outliers;

    public Integers $floor_number;

    public ApiComparablesPricesRequestV1Floors $floors;

    #[Required]
    public LocationBoundary $location_boundary;

    #[Range(min: 1.0, max: 2147483647.0)]
    public int $max_price;

    #[Range(min: 0.0, max: 2147483647.0)]
    public int $min_price;

    #[Required]
    public ApiComparablesPricesRequestV1Operation $operation;

    public ApiComparablesPricesRequestV1Orientation $orientation;

    #[Range(min: 20.0, max: 10000000.0)]
    public int $plot_area;

    #[Range(min: 0.0, max: 15000.0)]
    public int $rooms;

    #[Format('date'), NullableField]
    public ?string $sold_or_rented_after;

    public TargetPoint $target_point;

    #[Range(min: 5.0, max: 10000000.0)]
    public int $total_area;

    public ApiComparablesPricesRequestV1Views $views;

    public Strings $with_agencies;

    public Strings $without_agencies;
}
