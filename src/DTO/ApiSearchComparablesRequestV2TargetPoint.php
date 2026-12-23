<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesRequestV2TargetPoint extends DTO
{
    public string $address;

    public ApiSearchComparablesRequestV2TargetPointCadastralReference $cadastral_reference;

    public ApiSearchComparablesRequestV2TargetPointCoordinates $coordinates;
}
