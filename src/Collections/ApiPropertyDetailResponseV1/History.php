<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertyDetailResponseV1;

use \CasafariSDK\DTOs\ApiPropertyDetailResponseV1\History\Item;
use \TypedArray\TypedCollection;

final class History extends TypedCollection
{
    protected Item $type;
}
