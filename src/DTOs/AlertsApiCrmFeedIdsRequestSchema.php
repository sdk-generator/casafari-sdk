<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AlertsApiCrmFeedIdsRequestSchema extends DTO
{
    #[Required, Length(min: 1, max: 100)]
    public Strings $feed_ids;
}
