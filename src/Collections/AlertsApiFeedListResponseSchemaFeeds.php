<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\AlertsApiFeedSummarySchema;
use \TypedArray\TypedCollection;

final class AlertsApiFeedListResponseSchemaFeeds extends TypedCollection
{
    protected AlertsApiFeedSummarySchema $type;
}
