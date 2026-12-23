<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV1Coordinates extends DTO
{
    #[Required]
    public float $latitude;

    #[Required]
    public float $longitude;
}
