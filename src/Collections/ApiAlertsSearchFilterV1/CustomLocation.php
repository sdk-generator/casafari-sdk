<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\ApiAlertsSearchFilterV1;

use \CasafariSDK\DTOs\ApiAlertsSearchFilterV1\CustomLocation\Item;
use \TypedArray\TypedCollection;

final class CustomLocation extends TypedCollection
{
    protected Item $type;
}
