<?php
declare(strict_types=1);

namespace CasafariSDK\Query\Api\V1\Properties\Search;

use \CasafariSDK\Enums\QueryOrder;
use \CasafariSDK\Enums\Api\V1\Properties\Search\Post\QueryOrderBy;
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    #[Range(max: 100.0)]
    public int $limit;

    #[Range(max: 50000.0)]
    public int $offset;

    public QueryOrder $order;

    public QueryOrderBy $order_by;
}
