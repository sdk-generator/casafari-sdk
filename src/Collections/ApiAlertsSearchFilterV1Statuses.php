<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1StatusesItem;
use \TypedArray\TypedCollection;

final class ApiAlertsSearchFilterV1Statuses extends TypedCollection
{
    protected ApiAlertsSearchFilterV1StatusesItem $type;
}
