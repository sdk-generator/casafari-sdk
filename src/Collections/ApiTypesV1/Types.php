<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiTypesV1;

use \CasafariSDK\DTOs\ApiTypesV1\Types\Item;
use \TypedArray\TypedCollection;

final class Types extends TypedCollection
{
    protected Item $type;
}
