<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\AlertsApiValidationErrorArray;
use \SDKRuntime\Models\DTO;

final class AlertsApiHTTPValidationError extends DTO
{
    public AlertsApiValidationErrorArray $detail;
}
