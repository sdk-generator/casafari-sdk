<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\ApiAlertsFeedV1\FilterConditions;
use \TypedArray\TypedCollection;

final class ApiAlertsFeedV1FilterConditions extends TypedCollection
{
    protected FilterConditions $type;
}
