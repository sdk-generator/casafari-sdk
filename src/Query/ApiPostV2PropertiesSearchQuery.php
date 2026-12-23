<?php
declare(strict_types=1);

namespace CasafariSDK\Query;

use \CasafariSDK\Enums\Api\V2\Properties\Search\Post\{QueryOrder, QueryOrderBy};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class ApiPostV2PropertiesSearchQuery extends QueryParams
{
    public string $cursor;

    #[Range(max: 100.0)]
    public int $limit;

    public QueryOrder $order;

    public QueryOrderBy $order_by;

    #[Format('uuid')]
    public string $pagination_state_id;
}
