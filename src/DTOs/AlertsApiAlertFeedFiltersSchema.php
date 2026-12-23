<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    AlertsApiAlertFeedFiltersSchemaAlertSubtypes, AlertsApiAlertFeedFiltersSchemaCharacteristics,
    AlertsApiAlertFeedFiltersSchemaConditions, AlertsApiAlertFeedFiltersSchemaCustomLocations,
    AlertsApiAlertFeedFiltersSchemaDirections, AlertsApiAlertFeedFiltersSchemaFloors,
    AlertsApiAlertFeedFiltersSchemaStatuses, AlertsApiAlertFeedFiltersSchemaTypes, AlertsApiAlertFeedFiltersSchemaViews,
    Integers, Strings
};
use \CasafariSDK\DTOs\AlertsApi\Ranges\{
    IntRangeSchema1, IntRangeSchema2, IntRangeSchema3, IntRangeSchema4, IntRangeSchema5, IntRangeSchema6,
    IntRangeSchema7
};
use \CasafariSDK\Enums\{AlertsApiOperationEnum, AlertsApiOrientationEnum};
use \SDKRuntime\Attributes\{Items, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class AlertsApiAlertFeedFiltersSchema extends DTO
{
    public ?AlertsApiAlertFeedFiltersSchemaAlertSubtypes $alert_subtypes;

    public ?bool $auction;

    public ?bool $bank;

    public ?IntRangeSchema3 $bathrooms_range;

    public ?IntRangeSchema4 $bedrooms_range;

    #[Required]
    public AlertsApiOperationEnum $business_type;

    #[Items(min: 1), NullableField]
    public ?AlertsApiAlertFeedFiltersSchemaCharacteristics $characteristics;

    #[Items(min: 1), NullableField]
    public ?AlertsApiAlertFeedFiltersSchemaConditions $conditions;

    public ?IntRangeSchema6 $construction_year_range;

    #[Items(min: 1, max: 4), NullableField]
    public ?AlertsApiAlertFeedFiltersSchemaCustomLocations $custom_locations;

    #[Items(min: 1), NullableField]
    public ?AlertsApiAlertFeedFiltersSchemaDirections $directions;

    #[Items(min: 1), NullableField]
    public ?AlertsApiAlertFeedFiltersSchemaFloors $floors;

    public ?bool $has_agency_name;

    public ?bool $has_email;

    public ?bool $has_phone;

    #[Items(min: 1, max: 100), NullableField]
    public ?Integers $listing_ids;

    #[Items(min: 1, max: 100), NullableField]
    public ?Integers $location_ids;

    public ?bool $new_development;

    public ?AlertsApiOrientationEnum $orientation;

    public ?IntRangeSchema7 $plot_area_range;

    public ?IntRangeSchema2 $price_psqm_range;

    public ?IntRangeSchema1 $price_range;

    public ?bool $private;

    #[Items(min: 1, max: 100), NullableField]
    public ?Strings $ref_numbers;

    #[Items(min: 1), NullableField]
    public ?AlertsApiAlertFeedFiltersSchemaStatuses $statuses;

    public ?IntRangeSchema5 $total_area_range;

    #[Items(min: 1), NullableField]
    public ?AlertsApiAlertFeedFiltersSchemaTypes $types;

    #[Items(min: 1), NullableField]
    public ?AlertsApiAlertFeedFiltersSchemaViews $views;
}
