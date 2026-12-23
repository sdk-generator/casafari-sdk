<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{ApiTypesV1Types, ApiTypesV1TypesWithCountries};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiTypesV1 extends DTO
{
    #[Required]
    public ApiTypesV1Types $types;

    #[Required]
    public ApiTypesV1TypesWithCountries $types_with_countries;
}
