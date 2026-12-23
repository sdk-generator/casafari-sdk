<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1StatusesItem;
use \TypedArray\TypedCollection;

final class ApiAlertsFeedV1FilterStatuses extends TypedCollection
{
    protected ApiAlertsSearchFilterV1StatusesItem $type;
}
