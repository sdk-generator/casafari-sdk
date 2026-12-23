<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\ApiAlertsFeedV1\FilterCharacteristics;
use \TypedArray\TypedCollection;

final class ApiAlertsFeedV1FilterCharacteristics extends TypedCollection
{
    protected FilterCharacteristics $type;
}
