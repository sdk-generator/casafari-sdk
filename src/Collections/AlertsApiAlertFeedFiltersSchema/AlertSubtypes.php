<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApiAlertFeedFiltersSchema;

use \CasafariSDK\Enums\AlertsApiAlertSubtypeEnum;
use \TypedArray\TypedCollection;

final class AlertSubtypes extends TypedCollection
{
    protected AlertsApiAlertSubtypeEnum $type;
}
