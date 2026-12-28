<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiPropertiesSearchRequestV1;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1Conditions;
use \TypedArray\TypedCollection;

final class Conditions extends TypedCollection
{
    protected ApiAlertsSearchFilterV1Conditions $type;
}
