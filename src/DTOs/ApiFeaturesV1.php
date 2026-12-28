<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiFeaturesV1 extends DTO
{
    #[Required]
    public string $group;

    #[Required]
    public Strings $names;
}
