<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiZipCodeBoundaryV1\Boundary\Item\Item;
use \TypedArray\TypedCollection;

final class ApiZipCodeBoundaryV1BoundaryItem extends TypedCollection
{
    protected Item $type;
}
