<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV2\History\Item;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchResponseV2History extends TypedCollection
{
    protected Item $type;
}
