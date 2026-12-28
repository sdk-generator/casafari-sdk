<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiAlertsSearchFilterV1;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1Characteristics;
use \TypedArray\TypedCollection;

final class Characteristics extends TypedCollection
{
    protected ApiAlertsSearchFilterV1Characteristics $type;
}
