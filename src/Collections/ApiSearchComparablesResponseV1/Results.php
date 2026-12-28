<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesResponseV1;

use \CasafariSDK\DTOs\ApiSearchComparablesResponseV1\Results\Item;
use \TypedArray\TypedCollection;

final class Results extends TypedCollection
{
    protected Item $type;
}
