<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\History\Item;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchResponseV1History extends TypedCollection
{
    protected Item $type;
}
