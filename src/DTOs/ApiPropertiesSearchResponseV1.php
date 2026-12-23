<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{
    ApiPropertiesSearchResponseV1History, ApiPropertiesSearchResponseV1Listings,
    ApiPropertiesSearchResponseV1LocationsStructure, ApiPropertiesSearchResponseV1Operations,
    ApiPropertiesSearchResponseV1RentPriceHistory, ApiPropertiesSearchResponseV1RentStatusHistory,
    ApiPropertiesSearchResponseV1SalePriceHistory, ApiPropertiesSearchResponseV1SaleStatusHistory, Integers, Strings
};
use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\{
    Coordinates, Features, Location, RentPriceLastChange, RentTimeOnMarket, RetailData, SalePriceLastChange,
    SaleTimeOnMarket
};
use \CasafariSDK\Enums\{
    ApiPropertiesSearchResponseV1Condition, ApiPropertiesSearchResponseV1RentPeriod,
    ApiPropertiesSearchResponseV1RentStatus, ApiPropertiesSearchResponseV1SaleStatus, ApiPropertiesSearchResponseV1Type
};
use \SDKRuntime\Attributes\{Format, NullableField, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV1 extends DTO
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
    public ApiPropertiesSearchResponseV1Condition $condition;

    #[Required]
    public int $construction_year;

    #[Required, NullableField]
    public ?Coordinates $coordinates;

    #[Required]
    public string $description;

    #[ResponseOnly]
    public ?float $distance;

    #[Required]
    public string $energy_certificate;

    #[Required]
    public string $energy_rating;

    #[Required]
    public Features $features;

    #[Required, NullableField]
    public ?int $floor_number;

    #[Required]
    public float $gross_yield;

    public ApiPropertiesSearchResponseV1History $history;

    #[Required]
    public bool $is_auction_property;

    #[Required]
    public bool $is_bank_property;

    #[Required]
    public bool $is_private_property;

    #[Required]
    public ApiPropertiesSearchResponseV1Listings $listings;

    #[Required]
    public int $living_area;

    #[Required]
    public Location $location;

    #[Required]
    public ApiPropertiesSearchResponseV1LocationsStructure $locations_structure;

    #[Required, NullableField]
    public ?int $min_rent_area;

    public ?int $number_of_parkings;

    #[Required]
    public ApiPropertiesSearchResponseV1Operations $operations;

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
    public ApiPropertiesSearchResponseV1RentPeriod $rent_period;

    #[Required]
    public int $rent_price;

    #[Required]
    public int $rent_price_base;

    public ApiPropertiesSearchResponseV1RentPriceHistory $rent_price_history;

    #[Required, NullableField]
    public ?RentPriceLastChange $rent_price_last_change;

    #[Required]
    public float $rent_price_per_sqm;

    #[Required]
    public float $rent_price_per_sqm_base;

    #[Required]
    public ApiPropertiesSearchResponseV1RentStatus $rent_status;

    public ApiPropertiesSearchResponseV1RentStatusHistory $rent_status_history;

    #[Required, NullableField]
    public ?RentTimeOnMarket $rent_time_on_market;

    public ?RetailData $retail_data;

    #[Required]
    public int $rooms;

    #[Required]
    public string $sale_currency;

    #[Required]
    public int $sale_price;

    #[Required]
    public int $sale_price_base;

    public ApiPropertiesSearchResponseV1SalePriceHistory $sale_price_history;

    #[Required, NullableField]
    public ?SalePriceLastChange $sale_price_last_change;

    #[Required]
    public float $sale_price_per_sqm;

    #[Required]
    public float $sale_price_per_sqm_base;

    #[Required]
    public ApiPropertiesSearchResponseV1SaleStatus $sale_status;

    public ApiPropertiesSearchResponseV1SaleStatusHistory $sale_status_history;

    #[Required, NullableField]
    public ?SaleTimeOnMarket $sale_time_on_market;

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
    public ApiPropertiesSearchResponseV1Type $type;

    #[Required]
    public string $type_group;

    #[Required, NullableField]
    public ?string $zip_code;
}
