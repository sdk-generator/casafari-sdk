<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiPropertyDetailResponseV1\SalePriceHistory\Item;
use \TypedArray\TypedCollection;

final class ApiPropertyDetailResponseV1SalePriceHistory extends TypedCollection
{
    protected Item $type;
}
