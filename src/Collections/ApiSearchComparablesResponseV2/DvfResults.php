<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesResponseV2;

use \CasafariSDK\DTOs\ApiSearchComparablesResponseV2\DvfResults\Item;
use \TypedArray\TypedCollection;

final class DvfResults extends TypedCollection
{
    protected Item $type;
}
