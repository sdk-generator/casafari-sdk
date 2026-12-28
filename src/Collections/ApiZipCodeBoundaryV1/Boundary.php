<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiZipCodeBoundaryV1;

use \CasafariSDK\Collections\ApiZipCodeBoundaryV1\Boundary\Item;
use \TypedArray\TypedCollection;

final class Boundary extends TypedCollection
{
    protected Item $type;
}
