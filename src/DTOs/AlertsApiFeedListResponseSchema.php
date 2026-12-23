<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\AlertsApiFeedListResponseSchemaFeeds;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AlertsApiFeedListResponseSchema extends DTO
{
    #[Required]
    public AlertsApiFeedListResponseSchemaFeeds $feeds;

    public ?string $next_url;
}
