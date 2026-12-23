<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTO\AlertsApiCrmFeedSchema;
use \TypedArray\TypedCollection;

final class AlertsApiCrmFeedListResponseSchemaFeeds extends TypedCollection
{
    protected AlertsApiCrmFeedSchema $type;
}
