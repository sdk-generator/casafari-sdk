<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\MarketAnalyticsApiHTTPValidationErrorDetail;
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiHTTPValidationError extends DTO
{
    public MarketAnalyticsApiHTTPValidationErrorDetail $detail;
}
