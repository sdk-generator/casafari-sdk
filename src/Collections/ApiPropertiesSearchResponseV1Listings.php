<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\Listings\Item;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchResponseV1Listings extends TypedCollection
{
    protected Item $type;
}
