<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiGetLocationsV1\Coordinates\Item;
use \TypedArray\TypedCollection;

final class ApiGetLocationsV1Coordinates extends TypedCollection
{
    protected Item $type;
}
