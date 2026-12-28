<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesResponseV1\Results\Item;

use \CasafariSDK\Enums\ApiAlertDocumentsV1Operations;
use \TypedArray\TypedCollection;

final class Operations extends TypedCollection
{
    protected ApiAlertDocumentsV1Operations $type;
}
