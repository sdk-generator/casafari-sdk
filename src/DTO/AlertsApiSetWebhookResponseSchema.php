<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class AlertsApiSetWebhookResponseSchema extends DTO
{
    #[Required, NullableField]
    public ?string $secret;

    #[Required]
    public string $url;
}
