<?php
declare(strict_types=1);

namespace CasafariSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ApiGetV1ListingAlertsFeedsQuery extends QueryParams
{
    public bool $filter;

    public bool $only_self;
}
