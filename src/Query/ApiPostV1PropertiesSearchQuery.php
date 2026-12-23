<?php
declare(strict_types=1);

namespace CasafariSDK\Query;

use \CasafariSDK\Enums\Api\V1\Properties\Search\Post\{QueryOrder, QueryOrderBy};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class ApiPostV1PropertiesSearchQuery extends QueryParams
{
    #[Range(max: 100.0)]
    public int $limit;

    #[Range(max: 50000.0)]
    public int $offset;

    public QueryOrder $order;

    public QueryOrderBy $order_by;
}
