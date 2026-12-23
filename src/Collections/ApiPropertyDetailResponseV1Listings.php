<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiPropertyDetailResponseV1\Listings\Item;
use \TypedArray\TypedCollection;

final class ApiPropertyDetailResponseV1Listings extends TypedCollection
{
    protected Item $type;
}
