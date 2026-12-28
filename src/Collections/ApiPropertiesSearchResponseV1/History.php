<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchResponseV1;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\History\Item;
use \TypedArray\TypedCollection;

final class History extends TypedCollection
{
    protected Item $type;
}
