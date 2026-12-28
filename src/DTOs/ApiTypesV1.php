<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\ApiTypesV1\{Types, TypesWithCountries};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiTypesV1 extends DTO
{
    #[Required]
    public Types $types;

    #[Required]
    public TypesWithCountries $types_with_countries;
}
