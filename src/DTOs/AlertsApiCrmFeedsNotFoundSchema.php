<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AlertsApiCrmFeedsNotFoundSchema extends DTO
{
    #[Required]
    public string $detail;

    #[Required]
    public Strings $feed_ids;
}
