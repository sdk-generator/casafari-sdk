<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesRequestV2\LocationBoundary\Circle;

use \CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesRequestV2\LocationBoundary\Circle\TargetPoint\{
    CadastralReference, Coordinates
};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class TargetPoint extends DTO
{
    public string $address;

    public CadastralReference $cadastral_reference;

    public Coordinates $coordinates;

    #[Range(min: 1.0)]
    public int $property_id;

    #[Range(min: 1.0)]
    public int $property_unit_id;
}
