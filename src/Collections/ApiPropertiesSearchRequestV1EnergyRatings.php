<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\EnergyRatings;
use \TypedArray\TypedCollection;

final class ApiPropertiesSearchRequestV1EnergyRatings extends TypedCollection
{
    protected EnergyRatings $type;
}
