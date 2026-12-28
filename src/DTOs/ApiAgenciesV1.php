<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Integers;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiAgenciesV1 extends DTO
{
    #[Required]
    public string $agency_type;

    #[Required]
    public string $name;

    #[Required]
    public Integers $source_ids;
}
