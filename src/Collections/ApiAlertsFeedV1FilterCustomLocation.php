<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiAlertsFeedV1\Filter\CustomLocation\Item;
use \TypedArray\TypedCollection;

final class ApiAlertsFeedV1FilterCustomLocation extends TypedCollection
{
    protected Item $type;
}
