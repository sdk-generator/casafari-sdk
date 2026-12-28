<?php
declare(strict_types=1);

namespace CasafariSDK\Query\Api\V1\Properties\Search\ByPropertyId;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public int $limit;

    public int $offset;
}
