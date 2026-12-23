<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiDirectionEnum;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchRequestV2Directions extends TypedCollection
{
    protected AlertsApiDirectionEnum $type;
}
