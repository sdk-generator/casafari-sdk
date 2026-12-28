<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiAlertsFeedV1\Filter;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1AlertSubtypes;
use \TypedArray\TypedCollection;

final class AlertSubtypes extends TypedCollection
{
    protected ApiAlertsSearchFilterV1AlertSubtypes $type;
}
