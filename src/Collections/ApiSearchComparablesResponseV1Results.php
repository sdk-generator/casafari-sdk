<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiSearchComparablesResponseV1\Results\Item;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesResponseV1Results extends TypedCollection
{
    protected Item $type;
}
