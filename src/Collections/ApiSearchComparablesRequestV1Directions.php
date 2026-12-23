<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\Directions;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesRequestV1Directions extends TypedCollection
{
    protected Directions $type;
}
