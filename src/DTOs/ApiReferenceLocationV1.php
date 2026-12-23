<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\ApiReferenceLocationV1LocationsStructure;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiReferenceLocationV1 extends DTO
{
    #[Required]
    public string $administrative_level;

    #[Required]
    public int $location_id;

    #[Required]
    public ApiReferenceLocationV1LocationsStructure $locations_structure;

    #[Required]
    public string $name;

    #[Required]
    public int $parent_id;
}
