<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \stdClass;
use \CasafariSDK\Collections\AlertsApiValidationErrorLoc;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AlertsApiValidationError extends DTO
{
    public stdClass $ctx;

    public mixed $input;

    #[Required]
    public AlertsApiValidationErrorLoc $loc;

    #[Required]
    public string $msg;

    #[Required]
    public string $type;
}
