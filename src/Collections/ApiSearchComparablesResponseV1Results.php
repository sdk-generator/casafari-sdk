<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTO\ApiSearchComparablesResponseV1ResultsItem;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesResponseV1Results extends TypedCollection
{
    protected ApiSearchComparablesResponseV1ResultsItem $type;
}
