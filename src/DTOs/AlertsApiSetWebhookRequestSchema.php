<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Length, Required};
use \SDKRuntime\Models\DTO;

final class AlertsApiSetWebhookRequestSchema extends DTO
{
    #[Required, Format('uri'), Length(min: 1, max: 2083)]
    public string $url;
}
