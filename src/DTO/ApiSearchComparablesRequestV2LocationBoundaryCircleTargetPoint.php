<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesRequestV2LocationBoundaryCircleTargetPoint extends DTO
{
    public string $address;

    public ApiSearchComparablesRequestV2LocationBoundaryCircleTargetPointCadastralReference $cadastral_reference;

    public ApiSearchComparablesRequestV2LocationBoundaryCircleTargetPointCoordinates $coordinates;
}
