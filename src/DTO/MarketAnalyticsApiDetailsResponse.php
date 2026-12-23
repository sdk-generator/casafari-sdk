<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiDetailsResponse extends DTO
{
    #[Required]
    public string $details;
}
