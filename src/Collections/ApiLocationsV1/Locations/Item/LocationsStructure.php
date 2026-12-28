<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiLocationsV1\Locations\Item;

use \CasafariSDK\DTOs\ApiLocationsV1\Locations\Item\LocationsStructure\Item;
use \TypedArray\TypedCollection;

final class LocationsStructure extends TypedCollection
{
    protected Item $type;
}
