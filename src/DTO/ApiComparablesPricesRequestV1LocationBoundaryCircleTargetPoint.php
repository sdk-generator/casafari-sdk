<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiComparablesPricesRequestV1LocationBoundaryCircleTargetPoint extends DTO
{
    public string $address;

    public ApiComparablesPricesRequestV1LocationBoundaryCircleTargetPointCadastralReference $cadastral_reference;

    public ApiComparablesPricesRequestV1LocationBoundaryCircleTargetPointCoordinates $coordinates;
}
