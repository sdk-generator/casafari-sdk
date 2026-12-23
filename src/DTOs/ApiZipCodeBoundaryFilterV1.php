<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Enums\CountryCode;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiZipCodeBoundaryFilterV1 extends DTO
{
    #[Required]
    public CountryCode $country_code;

    #[Required]
    public string $zip_code;
}
