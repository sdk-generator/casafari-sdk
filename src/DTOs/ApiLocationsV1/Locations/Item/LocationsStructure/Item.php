<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiLocationsV1\Locations\Item\LocationsStructure;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $administrative_level;

    #[Required]
    public int $level;

    #[Required]
    public int $location_id;

    #[Required]
    public string $name;

    public Strings $zip_codes;
}
