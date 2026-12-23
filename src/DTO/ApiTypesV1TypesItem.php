<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiTypesV1TypesItem extends DTO
{
    #[Required]
    public string $group;

    #[Required]
    public Strings $names;
}
