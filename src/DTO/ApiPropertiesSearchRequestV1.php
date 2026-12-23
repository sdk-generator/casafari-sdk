<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchRequestV1Conditions, ApiPropertiesSearchRequestV1Directions,
    ApiPropertiesSearchRequestV1EnergyCertificates, ApiPropertiesSearchRequestV1EnergyRatings,
    ApiPropertiesSearchRequestV1Floors, ApiPropertiesSearchRequestV1PropertyTypes,
    ApiPropertiesSearchRequestV1SearchOperations, ApiPropertiesSearchRequestV1Types, ApiPropertiesSearchRequestV1Views,
    Integers, Strings
};
use \CasafariSDK\Enums\{
    AlertsApiDirectionEnum, AlertsApiFloorCategoryEnum, AlertsApiOrientationEnum, AlertsApiViewEnum,
    MarketAnalyticsApiExternalEnergyRatingEnum
};
use \SDKRuntime\Attributes\{Format, Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchRequestV1 extends DTO
{
    public bool $auction;

    public bool $bank;

    #[Range(min: 1.0, max: 15000.0)]
    public int $bathrooms_from;

    #[Range(min: 1.0, max: 15000.0)]
    public int $bathrooms_to;

    #[Range(min: 0.0, max: 15000.0)]
    public int $bedrooms_from;

    #[Range(min: 0.0, max: 15000.0)]
    public int $bedrooms_to;

    public bool $casafari_connect;

    public ApiPropertiesSearchRequestV1Characteristics $characteristics;

    public ApiPropertiesSearchRequestV1Conditions $conditions;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year_from;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year_to;

    #[Format('date-time')]
    public string $created_date_from;

    #[Format('date-time')]
    public string $created_date_to;

    public ApiPropertiesSearchRequestV1CustomLocationBoundary $custom_location_boundary;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_from;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_to;

    public AlertsApiDirectionEnum $direction;

    public ApiPropertiesSearchRequestV1Directions $directions;

    public MarketAnalyticsApiExternalEnergyRatingEnum $energy_certificate;

    public ApiPropertiesSearchRequestV1EnergyCertificates $energy_certificates;

    public ApiPropertiesSearchRequestV1EnergyRatings $energy_ratings;

    public bool $exclusive;

    public AlertsApiFloorCategoryEnum $floor;

    public Integers $floor_numbers;

    public ApiPropertiesSearchRequestV1Floors $floors;

    #[Range(min: 1.0, max: 20.0)]
    public float $gross_yield_from;

    #[Range(min: 1.0, max: 20.0)]
    public float $gross_yield_to;

    public Strings $listing_agents;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $living_area_from;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $living_area_to;

    #[Items(max: 100)]
    public Integers $location_ids;

    #[Range(min: 1.0, max: 15000.0)]
    public int $number_of_parkings_from;

    #[Range(min: 1.0, max: 15000.0)]
    public int $number_of_parkings_to;

    public AlertsApiOrientationEnum $orientation;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $plot_area_from;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $plot_area_to;

    #[Range(min: 1.0, max: 2147483647.0)]
    public int $price_from;

    #[Range(min: 1.0, max: 2147483647.0)]
    public int $price_per_sqm_from;

    #[Range(min: 1.0, max: 2147483647.0)]
    public int $price_per_sqm_to;

    #[Range(min: 1.0, max: 2147483647.0)]
    public int $price_to;

    public bool $private;

    #[Format('date')]
    public string $property_date_from;

    #[Format('date')]
    public string $property_date_to;

    public ApiPropertiesSearchRequestV1PropertyTypes $property_types;

    public Strings $ref_numbers;

    #[Range(min: 1.0, max: 15000.0)]
    public int $rooms_from;

    #[Range(min: 1.0, max: 15000.0)]
    public int $rooms_to;

    #[Required]
    public ApiPropertiesSearchRequestV1SearchOperations $search_operations;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $total_area_from;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $total_area_to;

    public ApiPropertiesSearchRequestV1Types $types;

    #[Format('date-time')]
    public string $updated_date_from;

    #[Format('date-time')]
    public string $updated_date_to;

    public AlertsApiViewEnum $view;

    public ApiPropertiesSearchRequestV1Views $views;

    public Strings $with_agencies;

    public Strings $without_agencies;
}
