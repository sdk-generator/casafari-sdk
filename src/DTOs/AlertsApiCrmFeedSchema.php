<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Enums\AlertsApiFeedStatusEnum;
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class AlertsApiCrmFeedSchema extends DTO
{
    #[Required]
    public string $feed_id;

    #[Required, NullableField]
    public ?string $feed_name;

    #[Required]
    public AlertsApiFeedStatusEnum $feed_status;

    #[Required]
    public string $user_email;

    #[Required]
    public string $user_id;
}
