<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertSubtypes;
use \TypedArray\TypedCollection;

final class ApiAlertsFeedV1FilterAlertSubtypes extends TypedCollection
{
    protected AlertSubtypes $type;
}
