<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\AlertsApiCrmFeedSchema;
use \TypedArray\TypedCollection;

final class AlertsApiCrmFeedSchemaArray extends TypedCollection
{
    protected AlertsApiCrmFeedSchema $type;
}
