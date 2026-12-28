<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchRequestV2\CustomLocationBoundary;

use \CasafariSDK\DTOs\ApiPropertiesSearchRequestV2\CustomLocationBoundary\Polygon\Item;
use \TypedArray\TypedCollection;

final class Polygon extends TypedCollection
{
    protected Item $type;
}
