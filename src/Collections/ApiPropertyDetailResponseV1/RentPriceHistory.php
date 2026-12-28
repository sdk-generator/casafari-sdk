<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertyDetailResponseV1;

use \CasafariSDK\DTOs\ApiPropertyDetailResponseV1\RentPriceHistory\Item;
use \TypedArray\TypedCollection;

final class RentPriceHistory extends TypedCollection
{
    protected Item $type;
}
