<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchComparablesRequestV2\LocationBoundary\Circle\TargetPoint;

use \CasafariSDK\Enums\ApiSearchComparablesRequestV2\LocationBoundary\Circle\TargetPoint\CadastralReferenceCountryCode;
use \SDKRuntime\Attributes\{RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class CadastralReference extends DTO
{
    #[RequestOnly, Required]
    public string $cadastral_reference;

    #[RequestOnly, Required]
    public CadastralReferenceCountryCode $country_code;

    #[RequestOnly]
    public string $municipality;

    #[RequestOnly]
    public string $province;
}
