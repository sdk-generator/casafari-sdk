<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\ApiSearchComparablesResponseV2\Results\ItemOperations;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesResponseV2ResultsItemOperations extends TypedCollection
{
    protected ItemOperations $type;
}
