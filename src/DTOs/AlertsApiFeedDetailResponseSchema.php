<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AlertsApiFeedDetailResponseSchema extends DTO
{
    #[Required]
    public int $feed_id;

    #[Required]
    public string $feed_name;

    #[Required]
    public AlertsApiAlertFeedFiltersSchema $filters;
}
