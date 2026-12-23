<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\SearchOperations;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchRequestV2SearchOperations extends TypedCollection
{
    protected SearchOperations $type;
}
