<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AlertsApiCreateAlertFeedRequestSchema extends DTO
{
    #[Required, Length(min: 1, max: 255)]
    public string $feed_name;

    #[Required]
    public AlertsApiAlertFeedFiltersSchema $filters;
}
