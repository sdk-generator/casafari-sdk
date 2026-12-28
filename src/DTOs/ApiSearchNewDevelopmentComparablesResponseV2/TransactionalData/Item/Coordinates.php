<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2\TransactionalData\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Coordinates extends DTO
{
    #[Required]
    public float $lat;

    #[Required]
    public float $lon;
}
