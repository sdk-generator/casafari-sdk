<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\Statuses;
use \TypedArray\TypedCollection;

final class ApiAlertsFeedV1FilterStatuses extends TypedCollection
{
    protected Statuses $type;
}
