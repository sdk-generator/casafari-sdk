<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTO\MarketAnalyticsApiGeoPoint;
use \TypedArray\TypedCollection;

final class MarketAnalyticsApiLocationBoundarySchemaPolygon extends TypedCollection
{
    protected MarketAnalyticsApiGeoPoint $type;
}
