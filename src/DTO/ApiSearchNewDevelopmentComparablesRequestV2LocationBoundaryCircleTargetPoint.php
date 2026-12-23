<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesRequestV2LocationBoundaryCircleTargetPoint extends DTO
{
    public string $address;

    public ApiSearchNewDevelopmentComparablesRequestV2LocationBoundaryCircleTargetPointCadastralReference $cadastral_reference;

    public ApiSearchNewDevelopmentComparablesRequestV2LocationBoundaryCircleTargetPointCoordinates $coordinates;

    #[Range(min: 1.0)]
    public int $property_id;

    #[Range(min: 1.0)]
    public int $property_unit_id;
}
