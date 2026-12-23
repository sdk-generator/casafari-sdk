<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiCharacteristicEnum;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchRequestV1CharacteristicsExclude extends TypedCollection
{
    protected AlertsApiCharacteristicEnum $type;
}
