<?php
declare(strict_types=1);

namespace CasafariSDK\Query\AlertsApi\Crm\AlertFeeds;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public ?string $cursor;

    #[Range(min: 1.0, max: 100.0)]
    public int $limit;
}
