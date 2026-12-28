<?php
declare(strict_types=1);

namespace CasafariSDK\Query\Api\V1\ListingAlerts\Feeds;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $filter;

    public bool $only_self;
}
