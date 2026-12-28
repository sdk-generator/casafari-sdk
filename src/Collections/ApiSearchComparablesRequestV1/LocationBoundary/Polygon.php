<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesRequestV1\LocationBoundary;

use \CasafariSDK\DTOs\ApiSearchComparablesRequestV1\LocationBoundary\Polygon\Item;
use \TypedArray\TypedCollection;

final class Polygon extends TypedCollection
{
    protected Item $type;
}
