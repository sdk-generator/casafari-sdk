<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiOperationEnum;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchResponseV1Operations extends TypedCollection
{
    protected AlertsApiOperationEnum $type;
}
