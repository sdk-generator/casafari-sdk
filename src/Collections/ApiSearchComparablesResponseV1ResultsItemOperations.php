<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\ApiSearchComparablesResponseV1\Results\ItemOperations;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesResponseV1ResultsItemOperations extends TypedCollection
{
    protected ItemOperations $type;
}
