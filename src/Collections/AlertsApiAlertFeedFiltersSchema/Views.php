<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApiAlertFeedFiltersSchema;

use \CasafariSDK\Enums\AlertsApiViewEnum;
use \TypedArray\TypedCollection;

final class Views extends TypedCollection
{
    protected AlertsApiViewEnum $type;
}
