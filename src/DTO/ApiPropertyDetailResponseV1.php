<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiPropertyDetailResponseV1History, ApiPropertyDetailResponseV1Listings,
    ApiPropertyDetailResponseV1LocationsStructure, ApiPropertyDetailResponseV1Operations,
    ApiPropertyDetailResponseV1RentPriceHistory, ApiPropertyDetailResponseV1RentStatusHistory,
    ApiPropertyDetailResponseV1SalePriceHistory, ApiPropertyDetailResponseV1SaleStatusHistory, Integers, Strings
};
use \CasafariSDK\Enums\{AlertsApiConditionEnum, AlertsApiRentStatusEnum, AlertsApiSaleStatusEnum, RentPeriod, Type};
use \SDKRuntime\Attributes\{Format, NullableField, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class ApiPropertyDetailResponseV1 extends DTO
{
    #[Required]
    public string $address;

    #[Required]
    public int $bathrooms;

    #[Required, NullableField]
    public ?int $bedrooms;

    #[Required, NullableField]
    public ?bool $casafari_connect;

    #[Required, NullableField]
    public ?string $ceiling_label;

    #[Required, Format('date')]
    public string $changed_at;

    #[Required]
    public AlertsApiConditionEnum $condition;

    #[Required]
    public int $construction_year;

    #[Required, NullableField]
    public ?ApiPropertyDetailResponseV1Coordinates $coordinates;

    #[Required]
    public string $description;

    #[ResponseOnly]
    public ?float $distance;

    #[Required]
    public string $energy_certificate;

    #[Required]
    public string $energy_rating;

    #[Required]
    public ApiPropertyDetailResponseV1Features $features;

    #[Required, NullableField]
    public ?int $floor_number;

    #[Required]
    public float $gross_yield;

    public ApiPropertyDetailResponseV1History $history;

    #[Required]
    public bool $is_auction_property;

    #[Required]
    public bool $is_bank_property;

    #[Required]
    public bool $is_private_property;

    #[Required]
    public ApiPropertyDetailResponseV1Listings $listings;

    #[Required]
    public int $living_area;

    #[Required]
    public ApiPropertyDetailResponseV1Location $location;

    #[Required]
    public ApiPropertyDetailResponseV1LocationsStructure $locations_structure;

    #[Required, NullableField]
    public ?int $min_rent_area;

    public ?int $number_of_parkings;

    #[Required]
    public ApiPropertyDetailResponseV1Operations $operations;

    #[ResponseOnly]
    public Strings $pictures;

    #[Required]
    public int $plot_area;

    #[Required]
    public int $primary_listing_id;

    #[Required]
    public int $property_id;

    #[ResponseOnly]
    public ?string $property_url;

    #[ResponseOnly]
    public Strings $ref_numbers;

    #[Required]
    public string $rent_currency;

    #[Required]
    public RentPeriod $rent_period;

    #[Required]
    public int $rent_price;

    #[Required]
    public int $rent_price_base;

    public ApiPropertyDetailResponseV1RentPriceHistory $rent_price_history;

    #[Required, NullableField]
    public ?ApiPropertyDetailResponseV1RentPriceLastChange $rent_price_last_change;

    #[Required]
    public float $rent_price_per_sqm;

    #[Required]
    public float $rent_price_per_sqm_base;

    #[Required]
    public AlertsApiRentStatusEnum $rent_status;

    public ApiPropertyDetailResponseV1RentStatusHistory $rent_status_history;

    #[Required, NullableField]
    public ?ApiPropertyDetailResponseV1RentTimeOnMarket $rent_time_on_market;

    public ?ApiPropertyDetailResponseV1RetailData $retail_data;

    #[Required]
    public int $rooms;

    #[Required]
    public string $sale_currency;

    #[Required]
    public int $sale_price;

    #[Required]
    public int $sale_price_base;

    public ApiPropertyDetailResponseV1SalePriceHistory $sale_price_history;

    #[Required, NullableField]
    public ?ApiPropertyDetailResponseV1SalePriceLastChange $sale_price_last_change;

    #[Required]
    public float $sale_price_per_sqm;

    #[Required]
    public float $sale_price_per_sqm_base;

    #[Required]
    public AlertsApiSaleStatusEnum $sale_status;

    public ApiPropertyDetailResponseV1SaleStatusHistory $sale_status_history;

    #[Required, NullableField]
    public ?ApiPropertyDetailResponseV1SaleTimeOnMarket $sale_time_on_market;

    public Integers $source_floor_numbers;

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

    #[Required, NullableField]
    public ?string $zip_code;
}
