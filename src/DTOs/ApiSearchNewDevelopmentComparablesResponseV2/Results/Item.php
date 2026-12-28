<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2\Results;

use \stdClass;
use \CasafariSDK\Collections\Strings;
use \CasafariSDK\Collections\ApiSearchNewDevelopmentComparablesResponseV2\Results\Item\{LocationsStructure, Operations};
use \CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2\Results\Item\{
    Coordinates, Features, Location, RentPriceLastChange, SalePriceLastChange
};
use \CasafariSDK\Enums\{
    ApiAlertDocumentsV1Condition, ApiAlertDocumentsV1RentPeriod, ApiAlertDocumentsV1RentStatus,
    ApiAlertDocumentsV1SaleStatus
};
use \CasafariSDK\Enums\ApiSearchNewDevelopmentComparablesResponseV2\Results\{ItemPool, ItemPriceType};
use \SDKRuntime\Attributes\{Format, NullableField, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $address;

    #[Required]
    public int $bathrooms;

    #[Required, NullableField]
    public ?int $bedrooms;

    #[Required]
    public ApiAlertDocumentsV1Condition $condition;

    #[Required]
    public int $construction_year;

    #[Required, NullableField]
    public ?Coordinates $coordinates;

    #[Required]
    public string $description;

    #[ResponseOnly]
    public ?float $distance;

    public string $energy_certificate;

    public string $energy_rating;

    #[Required]
    public Features $features;

    #[Required, NullableField]
    public ?int $floor_number;

    #[Required]
    public float $gross_yield;

    public bool $is_outlier;

    #[Required]
    public bool $is_private_property;

    #[Required]
    public float $last_rent_price_reduction;

    #[Required]
    public float $last_sale_price_reduction;

    #[Required]
    public Strings $listing_urls;

    #[Required]
    public int $living_area;

    #[Required]
    public Location $location;

    #[Required]
    public LocationsStructure $locations_structure;

    #[Required]
    public Operations $operations;

    #[ResponseOnly]
    public Strings $pictures;

    #[Required]
    public int $plot_area;

    #[Required]
    public ItemPool $pool;

    public ItemPriceType $price_type;

    #[Required]
    public int $primary_listing_id;

    #[Required]
    public int $property_id;

    #[Required]
    public int $property_unit_id;

    #[ResponseOnly]
    public ?string $property_url;

    #[Required]
    public Strings $ref_numbers;

    #[ResponseOnly]
    public int $rent_active_listings_count;

    #[Required]
    public string $rent_currency;

    #[Required]
    public ApiAlertDocumentsV1RentPeriod $rent_period;

    #[Required]
    public int $rent_price;

    #[Required]
    public int $rent_price_base;

    #[Required, NullableField]
    public ?RentPriceLastChange $rent_price_last_change;

    #[Required]
    public float $rent_price_per_sqm;

    #[Required]
    public float $rent_price_per_sqm_base;

    #[Required]
    public ApiAlertDocumentsV1RentStatus $rent_status;

    #[ResponseOnly]
    public ?stdClass $rent_time_on_market;

    #[Required, Format('date'), NullableField]
    public ?string $rented_at;

    #[Required]
    public int $rooms;

    #[ResponseOnly]
    public int $sale_active_listings_count;

    #[Required]
    public string $sale_currency;

    #[Required]
    public int $sale_price;

    #[Required]
    public int $sale_price_base;

    #[Required, NullableField]
    public ?SalePriceLastChange $sale_price_last_change;

    #[Required]
    public float $sale_price_per_sqm;

    #[Required]
    public float $sale_price_per_sqm_base;

    #[Required]
    public ApiAlertDocumentsV1SaleStatus $sale_status;

    #[ResponseOnly]
    public ?stdClass $sale_time_on_market;

    #[ResponseOnly]
    public float $similarity_score;

    #[Required, Format('date'), NullableField]
    public ?string $sold_at;

    #[Required]
    public int $terrace_area;

    #[ResponseOnly]
    public Strings $thumbnails;

    #[Required]
    public string $title;

    #[Required]
    public int $total_area;

    #[Required]
    public float $total_rent_price_change;

    #[Required]
    public float $total_sale_price_change;

    #[ResponseOnly]
    public string $type;

    #[ResponseOnly]
    public string $type_group;

    #[Required, NullableField]
    public ?string $zip_code;
}
