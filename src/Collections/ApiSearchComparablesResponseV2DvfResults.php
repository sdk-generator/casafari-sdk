<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiSearchComparablesResponseV2\DvfResults\Item;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesResponseV2DvfResults extends TypedCollection
{
    protected Item $type;
}
