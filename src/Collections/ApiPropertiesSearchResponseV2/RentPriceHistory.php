<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchResponseV2;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV2\RentPriceHistory\Item;
use \TypedArray\TypedCollection;

final class RentPriceHistory extends TypedCollection
{
    protected Item $type;
}
