<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiFloorCategoryEnum;
use \TypedArray\TypedCollection;

final class ApiSearchNewDevelopmentComparablesRequestV2Floors extends TypedCollection
{
    protected AlertsApiFloorCategoryEnum $type;
}
