<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\ApiLocationsTypeAheadFilterV1CountryCodes;
use \CasafariSDK\Enums\ApiLocationsTypeAheadFilterV1Lang;
use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class ApiLocationsTypeAheadFilterV1 extends DTO
{
    #[Required]
    public ApiLocationsTypeAheadFilterV1CountryCodes $country_codes;

    public ApiLocationsTypeAheadFilterV1Lang $lang;

    #[Required, Length(min: 2, max: 100)]
    public string $name;

    #[Range(min: 1.0, max: 100.0)]
    public int $size;
}
