<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV2\RentPriceHistory\Item;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchResponseV2RentPriceHistory extends TypedCollection
{
    protected Item $type;
}
