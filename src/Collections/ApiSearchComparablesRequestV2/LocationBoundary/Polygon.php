<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesRequestV2\LocationBoundary;

use \CasafariSDK\DTOs\ApiSearchComparablesRequestV2\LocationBoundary\Polygon\Item;
use \TypedArray\TypedCollection;

final class Polygon extends TypedCollection
{
    protected Item $type;
}
