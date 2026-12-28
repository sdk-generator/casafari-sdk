<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertyDetailResponseV1;

use \CasafariSDK\DTOs\ApiPropertyDetailResponseV1\SaleStatusHistory\Item;
use \TypedArray\TypedCollection;

final class SaleStatusHistory extends TypedCollection
{
    protected Item $type;
}
