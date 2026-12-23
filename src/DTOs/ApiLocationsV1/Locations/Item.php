<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiLocationsV1\Locations;

use \CasafariSDK\Collections\ApiLocationsV1LocationsItemLocationsStructure;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $administrative_level;

    #[Required]
    public int $location_id;

    #[Required]
    public ApiLocationsV1LocationsItemLocationsStructure $locations_structure;

    #[Required]
    public string $name;

    #[Required]
    public int $parent_id;
}
