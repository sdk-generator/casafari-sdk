<?php
declare(strict_types=1);

namespace CasafariSDK\Query\Api\V1\ListingAlerts\Feeds\ById;

use \CasafariSDK\Enums\ApiAlertDocumentsV1AlertSubtype;
use \CasafariSDK\Enums\Api\V1\ListingAlerts\Feeds\ById\Get\QueryOrderBy;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('date')]
    public string $alert_date_from;

    #[Format('date')]
    public string $alert_date_to;

    public ApiAlertDocumentsV1AlertSubtype $alert_subtype;

    #[Format('date-time')]
    public string $created_at_from;

    #[Format('date-time')]
    public string $created_at_to;

    #[Format('date-time')]
    public string $created_at_with_photos_from;

    #[Format('date-time')]
    public string $created_at_with_photos_to;

    public int $limit;

    public int $offset;

    public QueryOrderBy $order_by;
}
