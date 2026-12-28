<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiTypesV1\Types;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $group;

    #[Required]
    public Strings $names;
}
