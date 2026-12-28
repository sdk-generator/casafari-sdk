<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchResponseV1;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\SalePriceHistory\Item;
use \TypedArray\TypedCollection;

final class SalePriceHistory extends TypedCollection
{
    protected Item $type;
}
