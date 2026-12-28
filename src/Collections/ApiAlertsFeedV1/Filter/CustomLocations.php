<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiAlertsFeedV1\Filter;

use \CasafariSDK\Collections\ApiAlertsFeedV1\Filter\CustomLocations\Item;
use \TypedArray\TypedCollection;

final class CustomLocations extends TypedCollection
{
    protected Item $type;
}
