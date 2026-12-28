<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchResponseV2\Features;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1Views;
use \TypedArray\TypedCollection;

final class Views extends TypedCollection
{
    protected ApiAlertsSearchFilterV1Views $type;
}
