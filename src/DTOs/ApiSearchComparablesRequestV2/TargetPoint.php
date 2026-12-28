<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchComparablesRequestV2;

use \CasafariSDK\DTOs\ApiSearchComparablesRequestV2\TargetPoint\{CadastralReference, Coordinates};
use \SDKRuntime\Models\DTO;

final class TargetPoint extends DTO
{
    public string $address;

    public CadastralReference $cadastral_reference;

    public Coordinates $coordinates;
}
