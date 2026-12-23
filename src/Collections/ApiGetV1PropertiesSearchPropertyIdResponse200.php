<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\Api\V1\Properties\Search\ByPropertyId\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class ApiGetV1PropertiesSearchPropertyIdResponse200 extends TypedCollection
{
    protected Item $type;
}
