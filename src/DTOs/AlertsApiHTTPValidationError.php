<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\AlertsApiHTTPValidationErrorDetail;
use \SDKRuntime\Models\DTO;

final class AlertsApiHTTPValidationError extends DTO
{
    public AlertsApiHTTPValidationErrorDetail $detail;
}
