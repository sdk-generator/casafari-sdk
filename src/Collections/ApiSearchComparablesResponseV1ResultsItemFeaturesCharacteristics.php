<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiCharacteristicEnum;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesResponseV1ResultsItemFeaturesCharacteristics extends TypedCollection
{
    protected AlertsApiCharacteristicEnum $type;
}
