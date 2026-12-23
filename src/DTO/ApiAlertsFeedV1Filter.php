<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiAlertsFeedV1FilterAlertSubtypes, ApiAlertsFeedV1FilterCharacteristics, ApiAlertsFeedV1FilterConditions,
    ApiAlertsFeedV1FilterCustomLocation, ApiAlertsFeedV1FilterCustomLocations, ApiAlertsFeedV1FilterDirections,
    ApiAlertsFeedV1FilterFloors, ApiAlertsFeedV1FilterStatuses, ApiAlertsFeedV1FilterTypes, ApiAlertsFeedV1FilterViews,
    Integers, Strings
};
use \CasafariSDK\Enums\{
    AlertsApiDirectionEnum, AlertsApiFloorCategoryEnum, AlertsApiOperationEnum, AlertsApiOrientationEnum,
    AlertsApiViewEnum
};
use \SDKRuntime\Attributes\{Format, Items, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiAlertsFeedV1Filter extends DTO
{
    #[Format('date')]
    public string $alert_date_from;

    #[Format('date')]
    public string $alert_date_to;

    public ApiAlertsFeedV1FilterAlertSubtypes $alert_subtypes;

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

    public ApiAlertsFeedV1FilterCharacteristics $characteristics;

    public ApiAlertsFeedV1FilterConditions $conditions;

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
    public ApiAlertsFeedV1FilterCustomLocation $custom_location;

    #[Items(max: 4)]
    public ApiAlertsFeedV1FilterCustomLocations $custom_locations;

    public AlertsApiDirectionEnum $direction;

    public ApiAlertsFeedV1FilterDirections $directions;

    public bool $exclusive;

    public AlertsApiFloorCategoryEnum $floor;

    public ApiAlertsFeedV1FilterFloors $floors;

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
    public AlertsApiOperationEnum $operation;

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

    #[Items(max: 100)]
    public Integers $property_ids;

    public Strings $ref_numbers;

    public ApiAlertsFeedV1FilterStatuses $statuses;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $total_area_from;

    #[Range(min: 1.0, max: 10000000.0)]
    public int $total_area_to;

    public ApiAlertsFeedV1FilterTypes $types;

    public AlertsApiViewEnum $view;

    public ApiAlertsFeedV1FilterViews $views;

    public Strings $with_agencies;

    public Strings $without_agencies;
}
