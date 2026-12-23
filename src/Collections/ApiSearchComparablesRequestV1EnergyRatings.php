<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\Enums\EnergyRatings;
use \TypedArray\TypedCollection;

final class ApiSearchComparablesRequestV1EnergyRatings extends TypedCollection
{
    protected EnergyRatings $type;
}
