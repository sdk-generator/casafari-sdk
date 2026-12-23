<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiAlertSubtypeEnum;
use \TypedArray\TypedCollection;

final class AlertsApiAlertFeedFiltersSchemaAlertSubtypes extends TypedCollection
{
    protected AlertsApiAlertSubtypeEnum $type;
}
