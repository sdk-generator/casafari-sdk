<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertyDetailResponseV1;

use \CasafariSDK\DTOs\ApiPropertyDetailResponseV1\Listings\Item;
use \TypedArray\TypedCollection;

final class Listings extends TypedCollection
{
    protected Item $type;
}
