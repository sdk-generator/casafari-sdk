<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTO\ApiSearchComparablesResponseV2ResultsItem;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesResponseV2Results extends TypedCollection
{
    protected ApiSearchComparablesResponseV2ResultsItem $type;
}
