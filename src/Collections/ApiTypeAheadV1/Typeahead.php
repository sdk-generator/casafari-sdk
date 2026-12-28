<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiTypeAheadV1;

use \CasafariSDK\DTOs\ApiTypeAheadV1\Typeahead\Item;
use \TypedArray\TypedCollection;

final class Typeahead extends TypedCollection
{
    protected Item $type;
}
