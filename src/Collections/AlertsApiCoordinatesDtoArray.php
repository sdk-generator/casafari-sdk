<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\AlertsApiCoordinatesDto;
use \TypedArray\TypedCollection;

final class AlertsApiCoordinatesDtoArray extends TypedCollection
{
    protected AlertsApiCoordinatesDto $type;
}
