<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\AlertsApiValidationError;
use \TypedArray\TypedCollection;

final class AlertsApiHTTPValidationErrorDetail extends TypedCollection
{
    protected AlertsApiValidationError $type;
}
