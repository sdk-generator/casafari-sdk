<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiAIBuilderResponseV2 extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public string $url;
}
