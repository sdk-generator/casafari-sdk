<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Search\Post\Response200\Item;
use \TypedArray\TypedCollection;

final class ApiPostV1ListingAlertsSearchResponse200 extends TypedCollection
{
    protected Item $type;
}
