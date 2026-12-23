<?php
declare(strict_types=1);

namespace CasafariSDK\Query;

use \CasafariSDK\Enums\Api\V1\ListingAlerts\Search\Post\{QueryAlertSubtype, QueryOrderBy};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class ApiPostV1ListingAlertsSearchQuery extends QueryParams
{
    public QueryAlertSubtype $alert_subtype;

    #[Range(max: 100.0)]
    public int $limit;

    #[Range(max: 50000.0)]
    public int $offset;

    public QueryOrderBy $order_by;
}
