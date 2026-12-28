<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApiAlertFeedFiltersSchema;

use \CasafariSDK\Enums\AlertsApiCharacteristicEnum;
use \TypedArray\TypedCollection;

final class Characteristics extends TypedCollection
{
    protected AlertsApiCharacteristicEnum $type;
}
