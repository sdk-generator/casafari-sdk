<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2\DvfResults;

use \CasafariSDK\Collections\Strings;
use \CasafariSDK\Collections\ApiSearchNewDevelopmentComparablesResponseV2\DvfResults\Item\LocationsStructure;
use \CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2\DvfResults\Item\{Coordinates, Location};
use \CasafariSDK\Enums\{ApiAlertDocumentsV1SaleStatus, ApiAlertDocumentsV1Type};
use \CasafariSDK\Enums\ApiSearchNewDevelopmentComparablesResponseV2\DvfResults\ItemTypeGroup;
use \SDKRuntime\Attributes\{NullableField, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $address;

    #[Required]
    public int $bedrooms;

    #[Required, NullableField]
    public ?Coordinates $coordinates;

    #[ResponseOnly]
    public float $distance;

    #[Required]
    public int $dvf_reference;

    #[Required]
    public Location $location;

    #[Required]
    public LocationsStructure $locations_structure;

    #[Required]
    public int $plot_area;

    #[Required]
    public int $rooms;

    #[Required]
    public int $sale_price;

    #[Required]
    public int $sale_price_base;

    public float $sale_price_psqm;

    public float $sale_price_psqm_base;

    public ApiAlertDocumentsV1SaleStatus $sale_status;

    #[ResponseOnly]
    public ?string $sold_at;

    #[ResponseOnly]
    public Strings $thumbnails;

    #[Required]
    public int $total_area;

    #[Required]
    public ApiAlertDocumentsV1Type $type;

    #[Required]
    public ItemTypeGroup $type_group;
}
