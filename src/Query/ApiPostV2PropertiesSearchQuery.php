<?php
declare(strict_types=1);

namespace CasafariSDK\Query;

use \CasafariSDK\Enums\{Order, OrderBy2};
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class ApiPostV2PropertiesSearchQuery extends QueryParams
{
    public string $cursor;

    #[Range(max: 100.0)]
    public int $limit;

    public Order $order;

    public OrderBy2 $order_by;

    #[Format('uuid')]
    public string $pagination_state_id;
}
