<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesResponseV2ResultsItemLocationsStructureItem extends DTO
{
    #[Required]
    public string $administrative_level;

    #[Required]
    public int $location_id;

    #[Required]
    public string $name;

    public Strings $zip_codes;
}
