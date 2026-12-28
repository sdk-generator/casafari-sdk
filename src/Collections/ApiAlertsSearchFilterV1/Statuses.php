<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiAlertsSearchFilterV1;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1Statuses;
use \TypedArray\TypedCollection;

final class Statuses extends TypedCollection
{
    protected ApiAlertsSearchFilterV1Statuses $type;
}
