<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiAlertSubtypeEnum;
use \TypedArray\TypedCollection;

final class ApiAlertsSearchFilterV1AlertSubtypes extends TypedCollection
{
    protected AlertsApiAlertSubtypeEnum $type;
}
