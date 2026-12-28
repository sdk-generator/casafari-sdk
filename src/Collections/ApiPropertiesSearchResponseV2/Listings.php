<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchResponseV2;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV2\Listings\Item;
use \TypedArray\TypedCollection;

final class Listings extends TypedCollection
{
    protected Item $type;
}
