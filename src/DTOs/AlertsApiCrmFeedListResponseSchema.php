<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\AlertsApiCrmFeedListResponseSchemaFeeds;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AlertsApiCrmFeedListResponseSchema extends DTO
{
    #[Required]
    public AlertsApiCrmFeedListResponseSchemaFeeds $feeds;

    public ?string $next_url;
}
