<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchRequestV2Conditions, ApiPropertiesSearchRequestV2Directions,
    ApiPropertiesSearchRequestV2EnergyCertificates, ApiPropertiesSearchRequestV2EnergyRatings,
    ApiPropertiesSearchRequestV2Floors, ApiPropertiesSearchRequestV2PropertyTypes,
    ApiPropertiesSearchRequestV2SearchOperations, ApiPropertiesSearchRequestV2Types, ApiPropertiesSearchRequestV2Views,
    Integers, Strings
};
use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV2\{Characteristics, CustomLocationBoundary};
use \CasafariSDK\Enums\{
    ApiPropertiesSearchRequestV2Direction, ApiPropertiesSearchRequestV2EnergyCertificate,
    ApiPropertiesSearchRequestV2Floor, ApiPropertiesSearchRequestV2Orientation, ApiPropertiesSearchRequestV2View
};
use \SDKRuntime\Attributes\{Format, Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchRequestV2 extends DTO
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

    public Characteristics $characteristics;

    public ApiPropertiesSearchRequestV2Conditions $conditions;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year_from;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year_to;

    #[Format('date-time')]
    public string $created_date_from;

    #[Format('date-time')]
    public string $created_date_to;

    public CustomLocationBoundary $custom_location_boundary;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_from;

    #[Range(min: 1.0, max: 10000.0)]
    public int $days_on_market_to;

    public ApiPropertiesSearchRequestV2Direction $direction;

    public ApiPropertiesSearchRequestV2Directions $directions;

    public ApiPropertiesSearchRequestV2EnergyCertificate $energy_certificate;

    public ApiPropertiesSearchRequestV2EnergyCertificates $energy_certificates;

    public ApiPropertiesSearchRequestV2EnergyRatings $energy_ratings;

    public bool $exclusive;

    public ApiPropertiesSearchRequestV2Floor $floor;

    public Integers $floor_numbers;

    public ApiPropertiesSearchRequestV2Floors $floors;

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

    public ApiPropertiesSearchRequestV2Orientation $orientation;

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

    public ApiPropertiesSearchRequestV2PropertyTypes $property_types;

    public Strings $ref_numbers;

    #[Range(min: 1.0, max: 15000.0)]
    public int $rooms_from;

    #[Range(min: 1.0, max: 15000.0)]
    public int $rooms_to;

    #[Required]
    public ApiPropertiesSearchRequestV2SearchOperations $search_operations;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $total_area_from;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $total_area_to;

    public ApiPropertiesSearchRequestV2Types $types;

    #[Format('date-time')]
    public string $updated_date_from;

    #[Format('date-time')]
    public string $updated_date_to;

    public ApiPropertiesSearchRequestV2View $view;

    public ApiPropertiesSearchRequestV2Views $views;

    public Strings $with_agencies;

    public Strings $without_agencies;
}
