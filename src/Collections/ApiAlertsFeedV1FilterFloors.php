<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\Floors;
use \TypedArray\TypedCollection;

final class ApiAlertsFeedV1FilterFloors extends TypedCollection
{
    protected Floors $type;
}
