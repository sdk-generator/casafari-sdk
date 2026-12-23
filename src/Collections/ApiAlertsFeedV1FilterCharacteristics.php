<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiCharacteristicEnum;
use \TypedArray\TypedCollection;

final class ApiAlertsFeedV1FilterCharacteristics extends TypedCollection
{
    protected AlertsApiCharacteristicEnum $type;
}
