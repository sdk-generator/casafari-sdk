<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchResponseV2\Features;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1Directions;
use \TypedArray\TypedCollection;

final class Directions extends TypedCollection
{
    protected ApiAlertsSearchFilterV1Directions $type;
}
