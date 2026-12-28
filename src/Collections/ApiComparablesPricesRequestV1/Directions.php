<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiComparablesPricesRequestV1;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1Directions;
use \TypedArray\TypedCollection;

final class Directions extends TypedCollection
{
    protected ApiAlertsSearchFilterV1Directions $type;
}
