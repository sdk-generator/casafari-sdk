<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiSearchComparablesRequestV1TargetPoint extends DTO
{
    public string $address;

    public ApiSearchComparablesRequestV1TargetPointCadastralReference $cadastral_reference;

    public ApiSearchComparablesRequestV1TargetPointCoordinates $coordinates;
}
