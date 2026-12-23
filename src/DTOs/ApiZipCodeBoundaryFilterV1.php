<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Enums\ApiZipCodeBoundaryFilterV1CountryCode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiZipCodeBoundaryFilterV1 extends DTO
{
    #[Required]
    public ApiZipCodeBoundaryFilterV1CountryCode $country_code;

    #[Required]
    public string $zip_code;
}
