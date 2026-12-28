<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertyDetailResponseV1\Listings;

use \CasafariSDK\Collections\Strings;
use \CasafariSDK\Collections\ApiPropertyDetailResponseV1\Listings\Item\Companies;
use \CasafariSDK\DTOs\ApiPropertyDetailResponseV1\Listings\Item\ContactsInfo;
use \CasafariSDK\Enums\{ApiAlertDocumentsV1RentStatus, ApiAlertDocumentsV1SaleStatus};
use \SDKRuntime\Attributes\{Format, NullableField, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $agency;

    #[Required]
    public string $agency_legal_id;

    #[Required]
    public int $bathrooms;

    #[Required, NullableField]
    public ?int $bedrooms;

    #[Required, NullableField]
    public ?bool $casafari_connect;

    #[Required, NullableField]
    public ?string $ceiling_label;

    #[Required, NullableField]
    public ?float $commission;

    #[Required]
    public Companies $companies;

    #[Required]
    public int $construction_year;

    #[Required]
    public ContactsInfo $contacts_info;

    #[Required, Format('date')]
    public string $created_at;

    #[Required]
    public string $description;

    #[Required]
    public string $energy_certificate;

    #[Required]
    public string $energy_rating;

    #[Required, NullableField]
    public ?int $floor_number;

    #[Required]
    public string $heating_type;

    #[Required]
    public bool $is_auction_property;

    #[Required]
    public bool $is_bank_property;

    #[Required]
    public bool $is_private;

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

    #[Required, NullableField]
    public ?int $min_rent_area;

    #[ResponseOnly]
    public Strings $pictures;

    #[Required]
    public int $plot_area;

    #[ResponseOnly]
    public Strings $ref_numbers;

    #[Required]
    public string $rent_currency;

    #[Required]
    public int $rent_price;

    #[Required]
    public int $rent_price_base;

    #[Required]
    public ApiAlertDocumentsV1RentStatus $rent_status;

    #[Required]
    public int $rooms;

    #[Required]
    public string $sale_currency;

    #[Required]
    public int $sale_price;

    #[Required]
    public int $sale_price_base;

    #[Required]
    public ApiAlertDocumentsV1SaleStatus $sale_status;

    #[Required]
    public string $source_name;

    #[Required]
    public int $terrace_area;

    #[ResponseOnly]
    public Strings $thumbnails;

    #[Required]
    public int $total_area;
}
