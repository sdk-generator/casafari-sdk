<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Models\DTO;

final class AlertsApiRotateSecretRequestSchema extends DTO
{
    public bool $immediate;
}
