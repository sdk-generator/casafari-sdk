<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiTypeAheadV1\Typeahead\Item;

use \CasafariSDK\DTOs\ApiTypeAheadV1\Typeahead\Item\Breadcrumbs\Item;
use \TypedArray\TypedCollection;

final class Breadcrumbs extends TypedCollection
{
    protected Item $type;
}
