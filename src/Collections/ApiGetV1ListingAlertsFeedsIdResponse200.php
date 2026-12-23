<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\Api\V1\ListingAlerts\Feeds\ById\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class ApiGetV1ListingAlertsFeedsIdResponse200 extends TypedCollection
{
    protected Item $type;
}
