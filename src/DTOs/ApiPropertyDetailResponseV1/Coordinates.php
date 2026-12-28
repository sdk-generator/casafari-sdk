<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertyDetailResponseV1;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Coordinates extends DTO
{
    #[Required]
    public float $latitude;

    #[Required]
    public float $longitude;
}
