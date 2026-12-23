<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiAlertsFeedV1\Filter\CustomLocations\Item\Item;
use \TypedArray\TypedCollection;

final class ApiAlertsFeedV1FilterCustomLocationsItem extends TypedCollection
{
    protected Item $type;
}
