<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchComparablesRequestV2\LocationBoundary\Circle;

use \CasafariSDK\DTOs\ApiSearchComparablesRequestV2\LocationBoundary\Circle\TargetPoint\{
    CadastralReference, Coordinates
};
use \SDKRuntime\Models\DTO;

final class TargetPoint extends DTO
{
    public string $address;

    public CadastralReference $cadastral_reference;

    public Coordinates $coordinates;
}
