<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    ApiAlertsSearchFilterV1AlertSubtypes, ApiAlertsSearchFilterV1Characteristics, ApiAlertsSearchFilterV1Conditions,
    ApiAlertsSearchFilterV1CustomLocation, ApiAlertsSearchFilterV1CustomLocations, ApiAlertsSearchFilterV1Directions,
    ApiAlertsSearchFilterV1Floors, ApiAlertsSearchFilterV1Statuses, ApiAlertsSearchFilterV1Types,
    ApiAlertsSearchFilterV1Views, Integers, Strings
};
use \CasafariSDK\Enums\{
    ApiAlertsSearchFilterV1Direction, ApiAlertsSearchFilterV1Floor, ApiAlertsSearchFilterV1Operation,
    ApiAlertsSearchFilterV1Orientation, ApiAlertsSearchFilterV1View
};
use \SDKRuntime\Attributes\{Format, Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiAlertsSearchFilterV1 extends DTO
{
    #[Format('date')]
    public string $alert_date_from;

    #[Format('date')]
    public string $alert_date_to;

    public ApiAlertsSearchFilterV1AlertSubtypes $alert_subtypes;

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

    public ApiAlertsSearchFilterV1Characteristics $characteristics;

    public ApiAlertsSearchFilterV1Conditions $conditions;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year_from;

    #[Range(min: 1.0, max: 3000.0)]
    public int $construction_year_to;

    #[Format('date-time')]
    public string $created_at_from;

    #[Format('date-time')]
    public string $created_at_to;

    #[Format('date-time')]
    public string $created_at_with_photos_from;

    #[Format('date-time')]
    public string $created_at_with_photos_to;

    #[Items(min: 4)]
    public ApiAlertsSearchFilterV1CustomLocation $custom_location;

    #[Items(max: 4)]
    public ApiAlertsSearchFilterV1CustomLocations $custom_locations;

    public ApiAlertsSearchFilterV1Direction $direction;

    public ApiAlertsSearchFilterV1Directions $directions;

    public bool $exclusive;

    public ApiAlertsSearchFilterV1Floor $floor;

    public ApiAlertsSearchFilterV1Floors $floors;

    public bool $has_agency_name;

    public bool $has_email;

    public bool $has_phone;

    public Strings $listing_agents;

    #[Items(max: 100)]
    public Integers $listing_ids;

    #[Items(max: 100)]
    public Integers $location_ids;

    public bool $new_development;

    #[Required]
    public ApiAlertsSearchFilterV1Operation $operation;

    public ApiAlertsSearchFilterV1Orientation $orientation;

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

    #[Items(max: 100)]
    public Integers $property_ids;

    public Strings $ref_numbers;

    public ApiAlertsSearchFilterV1Statuses $statuses;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $total_area_from;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $total_area_to;

    public ApiAlertsSearchFilterV1Types $types;

    public ApiAlertsSearchFilterV1View $view;

    public ApiAlertsSearchFilterV1Views $views;

    public Strings $with_agencies;

    public Strings $without_agencies;
}
