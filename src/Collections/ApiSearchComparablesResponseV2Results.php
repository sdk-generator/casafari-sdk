<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiSearchComparablesResponseV2\Results\Item;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesResponseV2Results extends TypedCollection
{
    protected Item $type;
}
