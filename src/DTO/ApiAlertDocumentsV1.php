<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{ApiAlertDocumentsV1LocationsStructure, ApiAlertDocumentsV1Operations, Strings};
use \CasafariSDK\Enums\{
    AlertType, AlertsApiAlertSubtypeEnum, AlertsApiConditionEnum, AlertsApiRentStatusEnum, AlertsApiSaleStatusEnum,
    RentPeriod, Type
};
use \SDKRuntime\Attributes\{Format, NullableField, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class ApiAlertDocumentsV1 extends DTO
{
    #[Required]
    public string $address;

    #[Required]
    public string $agency;

    #[Required]
    public string $agency_legal_id;

    #[Required]
    public string $agent;

    #[Required, Format('date')]
    public string $alert_date;

    #[ResponseOnly]
    public ?string $alert_date_and_time;

    #[Required]
    public int $alert_id;

    #[Required, NullableField]
    public ?AlertsApiAlertSubtypeEnum $alert_subtype;

    #[Required]
    public AlertType $alert_type;

    #[Required, Format('date'), NullableField]
    public ?string $available_from;

    #[Required, Format('date'), NullableField]
    public ?string $available_to;

    #[Required]
    public int $bathrooms;

    #[Required, NullableField]
    public ?int $bedrooms;

    #[Required, NullableField]
    public ?string $cadastral_reference;

    #[Required]
    public AlertsApiConditionEnum $condition;

    #[Required]
    public int $construction_year;

    #[Required]
    public ApiAlertDocumentsV1ContactsInfo $contacts_info;

    #[Required, NullableField]
    public ?ApiAlertDocumentsV1Coordinates $coordinates;

    #[Required, Format('date-time')]
    public string $created_at;

    #[Required, Format('date-time'), NullableField]
    public ?string $created_at_with_photos;

    #[Required]
    public string $description;

    #[Required]
    public string $energy_certificate;

    #[Required]
    public string $energy_rating;

    #[Required]
    public ApiAlertDocumentsV1Features $features;

    #[Required]
    public string $heating_type;

    #[Required]
    public bool $is_auction_property;

    #[Required]
    public bool $is_bank_property;

    #[Required]
    public bool $is_new_development_property;

    #[Required]
    public bool $is_private_property;

    #[Required]
    public int $listing_id;

    #[ResponseOnly]
    public ?string $listing_old_url;

    #[Required]
    public string $listing_uid;

    #[ResponseOnly]
    public ?string $listing_url;

    #[Required]
    public int $living_area;

    #[Required]
    public ApiAlertDocumentsV1Location $location;

    #[Required]
    public ApiAlertDocumentsV1LocationsStructure $locations_structure;

    #[Required]
    public string $new_value;

    #[Required]
    public string $old_value;

    #[Required]
    public ApiAlertDocumentsV1Operations $operations;

    #[ResponseOnly]
    public Strings $pictures;

    #[Required]
    public int $plot_area;

    #[Required]
    public int $property_id;

    #[ResponseOnly]
    public ?string $property_url;

    #[Required]
    public string $ref;

    #[Required]
    public string $rent_currency;

    #[Required]
    public RentPeriod $rent_period;

    #[Required]
    public int $rent_price;

    #[Required]
    public int $rent_price_base;

    #[Required]
    public float $rent_price_per_sqm;

    #[Required]
    public float $rent_price_per_sqm_base;

    #[Required]
    public AlertsApiRentStatusEnum $rent_status;

    #[Required]
    public int $rooms;

    #[Required]
    public string $sale_currency;

    #[Required]
    public int $sale_price;

    #[Required]
    public int $sale_price_base;

    #[Required]
    public float $sale_price_per_sqm;

    #[Required]
    public float $sale_price_per_sqm_base;

    #[Required]
    public AlertsApiSaleStatusEnum $sale_status;

    #[Required]
    public string $source_name;

    #[Required]
    public int $terrace_area;

    #[ResponseOnly]
    public Strings $thumbnails;

    #[Required]
    public string $title;

    #[Required]
    public int $total_area;

    #[Required]
    public Type $type;

    #[Required]
    public string $type_group;

    #[Required, Format('date-time')]
    public string $updated_at;

    #[Required, NullableField]
    public ?string $zip_code;
}
