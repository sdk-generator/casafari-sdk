<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchResponseV1;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\RentPriceHistory\Item;
use \TypedArray\TypedCollection;

final class RentPriceHistory extends TypedCollection
{
    protected Item $type;
}
