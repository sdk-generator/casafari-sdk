<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchResponseV2;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV2\SalePriceHistory\Item;
use \TypedArray\TypedCollection;

final class SalePriceHistory extends TypedCollection
{
    protected Item $type;
}
