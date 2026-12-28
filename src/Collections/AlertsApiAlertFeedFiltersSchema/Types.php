<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApiAlertFeedFiltersSchema;

use \CasafariSDK\Enums\AlertsApiEstateTypeEnum;
use \TypedArray\TypedCollection;

final class Types extends TypedCollection
{
    protected AlertsApiEstateTypeEnum $type;
}
