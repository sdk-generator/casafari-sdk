<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchRequestV1\CustomLocationBoundary\Circle\TargetPoint;

use \CasafariSDK\Enums\ApiPropertiesSearchRequestV1\CustomLocationBoundary\Circle\TargetPoint\CadastralReferenceCountryCode;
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
