<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiSearchComparablesResponseV1\Results\Item\Features;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1Views;
use \TypedArray\TypedCollection;

final class Views extends TypedCollection
{
    protected ApiAlertsSearchFilterV1Views $type;
}
