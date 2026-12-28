<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesResponseV2;

use \CasafariSDK\DTOs\ApiSearchComparablesResponseV2\TransactionalData\Item;
use \TypedArray\TypedCollection;

final class TransactionalData extends TypedCollection
{
    protected Item $type;
}
