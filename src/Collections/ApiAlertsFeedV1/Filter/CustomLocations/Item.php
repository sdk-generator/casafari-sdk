<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiAlertsFeedV1\Filter\CustomLocations;

use \CasafariSDK\DTOs\ApiAlertsFeedV1\Filter\CustomLocations\Item\Item as ItemItem;
use \TypedArray\TypedCollection;

final class Item extends TypedCollection
{
    protected ItemItem $type;
}
