<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\AlertsApiViewEnum;
use \TypedArray\TypedCollection;

final class ApiPropertyDetailResponseV1FeaturesViews extends TypedCollection
{
    protected AlertsApiViewEnum $type;
}
