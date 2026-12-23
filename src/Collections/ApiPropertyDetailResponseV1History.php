<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiPropertyDetailResponseV1\History\Item;
use \TypedArray\TypedCollection;

final class ApiPropertyDetailResponseV1History extends TypedCollection
{
    protected Item $type;
}
