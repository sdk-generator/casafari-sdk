<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ApiComparablesPricesRequestV1TargetPoint extends DTO
{
    public string $address;

    public ApiComparablesPricesRequestV1TargetPointCadastralReference $cadastral_reference;

    public ApiComparablesPricesRequestV1TargetPointCoordinates $coordinates;
}
