<?php
declare(strict_types=1);

namespace CasafariSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ApiGetV1PropertiesSearchPropertyIdQuery extends QueryParams
{
    public int $limit;

    public int $offset;
}
