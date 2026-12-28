<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\MarketAnalyticsApiValidationErrorArray;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiHTTPValidationError extends DTO
{
    public MarketAnalyticsApiValidationErrorArray $detail;
}
