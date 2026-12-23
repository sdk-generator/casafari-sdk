<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchRequestV2CustomLocationBoundaryCircleTargetPoint extends DTO
{
    public string $address;

    public ApiPropertiesSearchRequestV2CustomLocationBoundaryCircleTargetPointCadastralReference $cadastral_reference;

    public ApiPropertiesSearchRequestV2CustomLocationBoundaryCircleTargetPointCoordinates $coordinates;
}
