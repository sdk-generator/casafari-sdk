<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV2\Listings\Item;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchResponseV2Listings extends TypedCollection
{
    protected Item $type;
}
