<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiFloorCategoryEnum;
use \TypedArray\TypedCollection;

final class ApiAlertsSearchFilterV1Floors extends TypedCollection
{
    protected AlertsApiFloorCategoryEnum $type;
}
