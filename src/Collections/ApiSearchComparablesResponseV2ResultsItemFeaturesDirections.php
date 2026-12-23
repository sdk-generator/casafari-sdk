<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiDirectionEnum;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesResponseV2ResultsItemFeaturesDirections extends TypedCollection
{
    protected AlertsApiDirectionEnum $type;
}
