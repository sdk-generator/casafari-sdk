<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTO\ApiTypeAheadV1TypeaheadItem;
use \TypedArray\TypedCollection;

final class ApiTypeAheadV1Typeahead extends TypedCollection
{
    protected ApiTypeAheadV1TypeaheadItem $type;
}
