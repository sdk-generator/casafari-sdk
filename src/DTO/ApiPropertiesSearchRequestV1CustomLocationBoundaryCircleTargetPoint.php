<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchRequestV1CustomLocationBoundaryCircleTargetPoint extends DTO
{
    public string $address;

    public ApiPropertiesSearchRequestV1CustomLocationBoundaryCircleTargetPointCadastralReference $cadastral_reference;

    public ApiPropertiesSearchRequestV1CustomLocationBoundaryCircleTargetPointCoordinates $coordinates;
}
