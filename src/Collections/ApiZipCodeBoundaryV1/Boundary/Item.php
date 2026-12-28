<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiZipCodeBoundaryV1\Boundary;

use \CasafariSDK\DTOs\ApiZipCodeBoundaryV1\Boundary\Item\Item as ItemItem;
use \TypedArray\TypedCollection;

final class Item extends TypedCollection
{
    protected ItemItem $type;
}
