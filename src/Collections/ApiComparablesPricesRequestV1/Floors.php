<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiComparablesPricesRequestV1;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1Floors;
use \TypedArray\TypedCollection;

final class Floors extends TypedCollection
{
    protected ApiAlertsSearchFilterV1Floors $type;
}
