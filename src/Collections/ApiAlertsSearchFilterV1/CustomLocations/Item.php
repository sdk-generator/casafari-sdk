<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiAlertsSearchFilterV1\CustomLocations;

use \CasafariSDK\DTOs\ApiAlertsSearchFilterV1\CustomLocations\Item\Item as ItemItem;
use \TypedArray\TypedCollection;

final class Item extends TypedCollection
{
    protected ItemItem $type;
}
