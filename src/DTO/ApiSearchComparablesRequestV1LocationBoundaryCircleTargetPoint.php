<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesRequestV1LocationBoundaryCircleTargetPoint extends DTO
{
    public string $address;

    public ApiSearchComparablesRequestV1LocationBoundaryCircleTargetPointCadastralReference $cadastral_reference;

    public ApiSearchComparablesRequestV1LocationBoundaryCircleTargetPointCoordinates $coordinates;
}
