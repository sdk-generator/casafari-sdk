<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchResponseV1;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\Listings\Item;
use \TypedArray\TypedCollection;

final class Listings extends TypedCollection
{
    protected Item $type;
}
