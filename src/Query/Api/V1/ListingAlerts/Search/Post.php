<?php
declare(strict_types=1);

namespace CasafariSDK\Query\Api\V1\ListingAlerts\Search;

use \CasafariSDK\Enums\ApiAlertDocumentsV1AlertSubtype;
use \CasafariSDK\Enums\Api\V1\ListingAlerts\Feeds\ById\Get\QueryOrderBy;
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public ApiAlertDocumentsV1AlertSubtype $alert_subtype;

    #[Range(max: 100.0)]
    public int $limit;

    #[Range(max: 50000.0)]
    public int $offset;

    public QueryOrderBy $order_by;
}
