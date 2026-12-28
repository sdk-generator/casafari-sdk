<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApiAlertFeedFiltersSchema;

use \CasafariSDK\Enums\AlertsApiDirectionEnum;
use \TypedArray\TypedCollection;

final class Directions extends TypedCollection
{
    protected AlertsApiDirectionEnum $type;
}
