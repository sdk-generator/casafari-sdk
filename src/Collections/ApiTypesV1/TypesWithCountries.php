<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiTypesV1;

use \CasafariSDK\DTOs\ApiTypesV1\TypesWithCountries\Item;
use \TypedArray\TypedCollection;

final class TypesWithCountries extends TypedCollection
{
    protected Item $type;
}
