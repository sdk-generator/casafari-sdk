<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertyDetailResponseV1;

use \CasafariSDK\DTOs\ApiPropertyDetailResponseV1\LocationsStructure\Item;
use \TypedArray\TypedCollection;

final class LocationsStructure extends TypedCollection
{
    protected Item $type;
}
