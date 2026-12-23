<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTO\ApiLocationsV1LocationsItem;
use \TypedArray\TypedCollection;

final class ApiLocationsV1Locations extends TypedCollection
{
    protected ApiLocationsV1LocationsItem $type;
}
