<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\RentPriceHistory\Item;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchResponseV1RentPriceHistory extends TypedCollection
{
    protected Item $type;
}
