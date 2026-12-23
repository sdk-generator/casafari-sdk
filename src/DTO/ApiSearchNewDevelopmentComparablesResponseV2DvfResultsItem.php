<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{ApiSearchNewDevelopmentComparablesResponseV2DvfResultsItemLocationsStructure, Strings};
use \CasafariSDK\Enums\{AlertsApiSaleStatusEnum, Type, TypeGroup};
use \SDKRuntime\Attributes\{NullableField, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesResponseV2DvfResultsItem extends DTO
{
    #[Required]
    public string $address;

    #[Required]
    public int $bedrooms;

    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2DvfResultsItemCoordinates $coordinates;

    #[ResponseOnly]
    public float $distance;

    #[Required]
    public int $dvf_reference;

    #[Required]
    public ApiSearchNewDevelopmentComparablesResponseV2DvfResultsItemLocation $location;

    #[Required]
    public ApiSearchNewDevelopmentComparablesResponseV2DvfResultsItemLocationsStructure $locations_structure;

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

    public AlertsApiSaleStatusEnum $sale_status;

    #[ResponseOnly]
    public ?string $sold_at;

    #[ResponseOnly]
    public Strings $thumbnails;

    #[Required]
    public int $total_area;

    #[Required]
    public Type $type;

    #[Required]
    public TypeGroup $type_group;
}
