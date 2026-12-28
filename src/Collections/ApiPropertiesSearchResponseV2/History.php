<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchResponseV2;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV2\History\Item;
use \TypedArray\TypedCollection;

final class History extends TypedCollection
{
    protected Item $type;
}
