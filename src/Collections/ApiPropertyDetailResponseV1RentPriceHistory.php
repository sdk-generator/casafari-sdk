<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiPropertyDetailResponseV1\RentPriceHistory\Item;
use \TypedArray\TypedCollection;

final class ApiPropertyDetailResponseV1RentPriceHistory extends TypedCollection
{
    protected Item $type;
}
