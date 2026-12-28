<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiComparablesPricesRequestV1\LocationBoundary;

use \CasafariSDK\DTOs\ApiComparablesPricesRequestV1\LocationBoundary\Polygon\Item;
use \TypedArray\TypedCollection;

final class Polygon extends TypedCollection
{
    protected Item $type;
}
