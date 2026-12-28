<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiAlertsFeedV1\Filter;

use \CasafariSDK\Enums\ApiAlertsSearchFilterV1Types;
use \TypedArray\TypedCollection;

final class Types extends TypedCollection
{
    protected ApiAlertsSearchFilterV1Types $type;
}
