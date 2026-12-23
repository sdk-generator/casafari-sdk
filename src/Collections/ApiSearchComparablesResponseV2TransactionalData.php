<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiSearchComparablesResponseV2\TransactionalData\Item;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesResponseV2TransactionalData extends TypedCollection
{
    protected Item $type;
}
