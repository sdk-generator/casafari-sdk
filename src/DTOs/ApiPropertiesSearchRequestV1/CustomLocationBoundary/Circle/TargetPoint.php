<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchRequestV1\CustomLocationBoundary\Circle;

use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV1\CustomLocationBoundary\Circle\TargetPoint\{
    CadastralReference, Coordinates
};
use \SDKRuntime\Models\DTO;

final class TargetPoint extends DTO
{
    public string $address;

    public CadastralReference $cadastral_reference;

    public Coordinates $coordinates;
}
