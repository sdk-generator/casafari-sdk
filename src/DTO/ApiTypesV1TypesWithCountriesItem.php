<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiTypesV1TypesWithCountriesItem extends DTO
{
    #[Required]
    public Strings $countries;

    #[Required]
    public string $name;
}
