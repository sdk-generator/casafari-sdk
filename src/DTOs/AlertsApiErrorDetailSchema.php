<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AlertsApiErrorDetailSchema extends DTO
{
    #[Required]
    public string $detail;
}
