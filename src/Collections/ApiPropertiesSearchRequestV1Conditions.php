<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\Conditions;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchRequestV1Conditions extends TypedCollection
{
    protected Conditions $type;
}
