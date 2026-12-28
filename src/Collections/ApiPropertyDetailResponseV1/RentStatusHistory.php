<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertyDetailResponseV1;

use \CasafariSDK\DTOs\ApiPropertyDetailResponseV1\RentStatusHistory\Item;
use \TypedArray\TypedCollection;

final class RentStatusHistory extends TypedCollection
{
    protected Item $type;
}
