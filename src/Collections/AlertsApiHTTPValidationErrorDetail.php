<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTO\AlertsApiValidationError;
use \TypedArray\TypedCollection;

final class AlertsApiHTTPValidationErrorDetail extends TypedCollection
{
    protected AlertsApiValidationError $type;
}
