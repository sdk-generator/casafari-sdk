<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchResponseV1\Features;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1Characteristics;
use \TypedArray\TypedCollection;

final class Characteristics extends TypedCollection
{
    protected ApiAlertsSearchFilterV1Characteristics $type;
}
