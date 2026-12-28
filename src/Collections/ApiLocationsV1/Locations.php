<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiLocationsV1;

use \CasafariSDK\DTOs\ApiLocationsV1\Locations\Item;
use \TypedArray\TypedCollection;

final class Locations extends TypedCollection
{
    protected Item $type;
}
