<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiGetLocationsV1;

use \CasafariSDK\DTOs\ApiGetLocationsV1\Coordinates\Item;
use \TypedArray\TypedCollection;

final class Coordinates extends TypedCollection
{
    protected Item $type;
}
