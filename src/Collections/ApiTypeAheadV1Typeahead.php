<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\ApiTypeAheadV1\Typeahead\Item;
use \TypedArray\TypedCollection;

final class ApiTypeAheadV1Typeahead extends TypedCollection
{
    protected Item $type;
}
