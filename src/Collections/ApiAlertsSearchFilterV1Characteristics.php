<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiCharacteristicEnum;
use \TypedArray\TypedCollection;

final class ApiAlertsSearchFilterV1Characteristics extends TypedCollection
{
    protected AlertsApiCharacteristicEnum $type;
}
