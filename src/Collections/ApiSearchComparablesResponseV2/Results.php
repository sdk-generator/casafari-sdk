<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesResponseV2;

use \CasafariSDK\DTOs\ApiSearchComparablesResponseV2\Results\Item;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    protected Item $type;
}
