<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApiAlertFeedFiltersSchema;

use \CasafariSDK\Enums\AlertsApiFloorCategoryEnum;
use \TypedArray\TypedCollection;

final class Floors extends TypedCollection
{
    protected AlertsApiFloorCategoryEnum $type;
}
