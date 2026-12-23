<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTO\AlertsApiFeedSummarySchema;
use \TypedArray\TypedCollection;

final class AlertsApiFeedListResponseSchemaFeeds extends TypedCollection
{
    protected AlertsApiFeedSummarySchema $type;
}
