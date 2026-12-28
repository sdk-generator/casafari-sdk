<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\ApiLocationsV1\Locations;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiLocationsV1 extends DTO
{
    #[Required]
    public Locations $locations;
}
