<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{Integers, Strings};
use \CasafariSDK\Collections\ApiSearchComparablesRequestV1\{
    ComparablesTypes, Directions, EnergyCertificates, EnergyRatings, Floors, Views
};
use \CasafariSDK\DTOs\ApiSearchComparablesRequestV1\{Characteristics, Coordinates, LocationBoundary, TargetPoint};
use \CasafariSDK\Enums\{
    ApiAlertDocumentsV1Condition, ApiAlertsSearchFilterV1Direction, ApiAlertsSearchFilterV1Floor,
    ApiAlertsSearchFilterV1Operation, ApiAlertsSearchFilterV1Orientation, ApiAlertsSearchFilterV1View,
    ApiComparablesPricesRequestV1ComparablesType, ApiComparablesPricesRequestV1EnergyCertificate,
    ApiSearchComparablesRequestV1BusinessType, ApiSearchComparablesRequestV1PropertyType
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

    public ApiComparablesPricesRequestV1ComparablesType $comparables_type;

    #[Required]
    public ComparablesTypes $comparables_types;

    public ApiAlertDocumentsV1Condition $condition;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year;

    public Coordinates $coordinates;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_from;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_to;

    public ApiAlertsSearchFilterV1Direction $direction;

    public Directions $directions;

    #[Range(min: 0.05, max: 50.0)]
    public float $distance;

    public ApiComparablesPricesRequestV1EnergyCertificate $energy_certificate;

    public EnergyCertificates $energy_certificates;

    public EnergyRatings $energy_ratings;

    public bool $exclude_outliers;

    public ApiAlertsSearchFilterV1Floor $floor;

    public Integers $floor_number;

    public Floors $floors;

    #[Required]
    public LocationBoundary $location_boundary;

    #[Range(min: 1.0, max: 2147483647.0)]
    public int $max_price;

    #[Range(min: 0.0, max: 2147483647.0)]
    public int $min_price;

    #[Required]
    public ApiAlertsSearchFilterV1Operation $operation;

    public ApiAlertsSearchFilterV1Orientation $orientation;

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

    public ApiAlertsSearchFilterV1View $view;

    public Views $views;

    public Strings $with_agencies;

    public Strings $without_agencies;
}
