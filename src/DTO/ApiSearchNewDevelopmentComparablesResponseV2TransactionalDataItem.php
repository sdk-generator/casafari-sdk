<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\ApiSearchNewDevelopmentComparablesResponseV2TransactionalDataItemLocationsStructure;
use \CasafariSDK\Enums\{CountryCode3, Type};
use \SDKRuntime\Attributes\{Format, NullableField, Pattern, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesResponseV2TransactionalDataItem extends DTO
{
    #[Required, NullableField]
    public ?string $address;

    #[Required, NullableField]
    public ?int $bathrooms;

    #[Required, NullableField]
    public ?int $bedrooms;

    #[Required, NullableField]
    public ?string $cadastral_reference;

    #[Required, NullableField]
    public ?int $construction_year;

    #[Required]
    public ApiSearchNewDevelopmentComparablesResponseV2TransactionalDataItemCoordinates $coordinates;

    #[Required]
    public CountryCode3 $country_code;

    #[Required, NullableField]
    public ?string $currency;

    #[ResponseOnly]
    public ?float $distance;

    #[Required]
    public int $id;

    #[Required, Pattern('^(?:[a-z0-9.+-]*)://(?:[^\\s:@/]+(?::[^\\s:@/]*)?@)?(?:(?:0|25[0-5]|2[0-4][0-9]|1[0-9]?[0-9]?|[1-9][0-9]?)(?:\\.(?:0|25[0-5]|2[0-4][0-9]|1[0-9]?[0-9]?|[1-9][0-9]?)){3}|\\[[0-9a-f:.]+\\]|([a-z¡-￿0-9](?:[a-z¡-￿0-9-]{0,61}[a-z¡-￿0-9])?(?:\\.(?!-)[a-z¡-￿0-9-]{1,63}(?<!-))*\\.(?!-)(?:[a-z¡-￿-]{2,63}|xn--[a-z0-9]{1,59})(?<!-)\\.?|localhost))(?::[0-9]{1,5})?(?:[/?#][^\\s]*)?\\z'), Format('uri'), NullableField]
    public ?string $image_url;

    #[Required]
    public ApiSearchNewDevelopmentComparablesResponseV2TransactionalDataItemLocation $location;

    #[Required, NullableField]
    public ?int $location_id;

    #[Required]
    public ApiSearchNewDevelopmentComparablesResponseV2TransactionalDataItemLocationsStructure $locations_structure;

    #[Required, NullableField]
    public ?float $plot_area;

    #[Required, NullableField]
    public ?float $price;

    #[Required, NullableField]
    public ?float $price_per_sqm;

    #[Required, NullableField]
    public ?string $reference;

    #[Required, NullableField]
    public ?int $rooms;

    #[Required, Format('date'), NullableField]
    public ?string $sold_at;

    #[Required, NullableField]
    public ?string $source_annexes;

    #[Required, NullableField]
    public ?string $source_typology;

    #[Required, NullableField]
    public ?float $total_area;

    #[Required]
    public Type $type;

    #[Required, NullableField]
    public ?string $type_group;

    #[Required, NullableField]
    public ?bool $with_mortgage;
}
