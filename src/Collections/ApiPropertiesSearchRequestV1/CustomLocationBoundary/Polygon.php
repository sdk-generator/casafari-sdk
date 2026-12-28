<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchRequestV1\CustomLocationBoundary;

use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV1\CustomLocationBoundary\Polygon\Item;
use \TypedArray\TypedCollection;

final class Polygon extends TypedCollection
{
    protected Item $type;
}
