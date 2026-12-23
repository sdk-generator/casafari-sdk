<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiLocationsV1\Locations\Item;
use \TypedArray\TypedCollection;

final class ApiLocationsV1Locations extends TypedCollection
{
    protected Item $type;
}
