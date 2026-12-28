<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{Integers, Strings};
use \CasafariSDK\Collections\AlertsApiAlertFeedFiltersSchema\{
    AlertSubtypes, Characteristics, Conditions, CustomLocations, Directions, Floors, Statuses, Types, Views
};
use \CasafariSDK\DTOs\AlertsApi\Ranges\{
    IntRangeSchema1, IntRangeSchema2, IntRangeSchema3, IntRangeSchema4, IntRangeSchema5, IntRangeSchema6,
    IntRangeSchema7
};
use \CasafariSDK\Enums\{AlertsApiOperationEnum, AlertsApiOrientationEnum};
use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class AlertsApiAlertFeedFiltersSchema extends DTO
{
    public ?AlertSubtypes $alert_subtypes;

    public ?bool $auction;

    public ?bool $bank;

    public ?IntRangeSchema3 $bathrooms_range;

    public ?IntRangeSchema4 $bedrooms_range;

    #[Required]
    public AlertsApiOperationEnum $business_type;

    #[Length(min: 1), NullableField]
    public ?Characteristics $characteristics;

    #[Length(min: 1), NullableField]
    public ?Conditions $conditions;

    public ?IntRangeSchema6 $construction_year_range;

    #[Length(min: 1, max: 4), NullableField]
    public ?CustomLocations $custom_locations;

    #[Length(min: 1), NullableField]
    public ?Directions $directions;

    #[Length(min: 1), NullableField]
    public ?Floors $floors;

    public ?bool $has_agency_name;

    public ?bool $has_email;

    public ?bool $has_phone;

    #[Length(min: 1, max: 100), NullableField]
    public ?Integers $listing_ids;

    #[Length(min: 1, max: 100), NullableField]
    public ?Integers $location_ids;

    public ?bool $new_development;

    public ?AlertsApiOrientationEnum $orientation;

    public ?IntRangeSchema7 $plot_area_range;

    public ?IntRangeSchema2 $price_psqm_range;

    public ?IntRangeSchema1 $price_range;

    public ?bool $private;

    #[Length(min: 1, max: 100), NullableField]
    public ?Strings $ref_numbers;

    #[Length(min: 1), NullableField]
    public ?Statuses $statuses;

    public ?IntRangeSchema5 $total_area_range;

    #[Length(min: 1), NullableField]
    public ?Types $types;

    #[Length(min: 1), NullableField]
    public ?Views $views;
}
