<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Enums\CountryCode2;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesRequestV2LocationBoundaryCircleTargetPointCadastralReference extends DTO
{
    #[RequestOnly, Required]
    public string $cadastral_reference;

    #[RequestOnly, Required]
    public CountryCode2 $country_code;

    #[RequestOnly]
    public string $municipality;

    #[RequestOnly]
    public string $province;
}
