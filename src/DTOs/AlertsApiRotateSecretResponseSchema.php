<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AlertsApiRotateSecretResponseSchema extends DTO
{
    #[Required]
    public string $secret;
}
