<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\RentStatusHistory\Item;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchResponseV1RentStatusHistory extends TypedCollection
{
    protected Item $type;
}
