<?php
declare(strict_types=1);

namespace CasafariSDK\Query;

use \CasafariSDK\Enums\{AlertsApiAlertSubtypeEnum, OrderBy};
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class ApiPostV1ListingAlertsSearchQuery extends QueryParams
{
    public AlertsApiAlertSubtypeEnum $alert_subtype;

    #[Range(max: 100.0)]
    public int $limit;

    #[Range(max: 50000.0)]
    public int $offset;

    public OrderBy $order_by;
}
