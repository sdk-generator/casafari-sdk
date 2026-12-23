<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesResponseV2TransactionalDataItemCoordinates extends DTO
{
    #[Required]
    public float $lat;

    #[Required]
    public float $lon;
}
