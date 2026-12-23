<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiCharacteristicEnum;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesRequestV1CharacteristicsMustHave extends TypedCollection
{
    protected AlertsApiCharacteristicEnum $type;
}
