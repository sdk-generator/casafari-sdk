<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\ApiAlertsFeedV1\FilterStatuses;
use \TypedArray\TypedCollection;

final class ApiAlertsFeedV1FilterStatuses extends TypedCollection
{
    protected FilterStatuses $type;
}
