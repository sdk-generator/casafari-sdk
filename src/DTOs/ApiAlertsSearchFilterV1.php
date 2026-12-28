<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{Integers, Strings};
use \CasafariSDK\Collections\ApiAlertsSearchFilterV1\{
    AlertSubtypes, Characteristics, Conditions, CustomLocation, CustomLocations, Directions, Floors, Statuses, Types,
    Views
};
use \CasafariSDK\Enums\{
    ApiAlertsSearchFilterV1Direction, ApiAlertsSearchFilterV1Floor, ApiAlertsSearchFilterV1Operation,
    ApiAlertsSearchFilterV1Orientation, ApiAlertsSearchFilterV1View
};
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiAlertsSearchFilterV1 extends DTO
{
    #[Format('date')]
    public string $alert_date_from;

    #[Format('date')]
    public string $alert_date_to;

    public AlertSubtypes $alert_subtypes;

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

    public Characteristics $characteristics;

    public Conditions $conditions;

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

    #[Length(min: 4)]
    public CustomLocation $custom_location;

    #[Length(max: 4)]
    public CustomLocations $custom_locations;

    public ApiAlertsSearchFilterV1Direction $direction;

    public Directions $directions;

    public bool $exclusive;

    public ApiAlertsSearchFilterV1Floor $floor;

    public Floors $floors;

    public bool $has_agency_name;

    public bool $has_email;

    public bool $has_phone;

    public Strings $listing_agents;

    #[Length(max: 100)]
    public Integers $listing_ids;

    #[Length(max: 100)]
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

    #[Length(max: 100)]
    public Integers $property_ids;

    public Strings $ref_numbers;

    public Statuses $statuses;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $total_area_from;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $total_area_to;

    public Types $types;

    public ApiAlertsSearchFilterV1View $view;

    public Views $views;

    public Strings $with_agencies;

    public Strings $without_agencies;
}
