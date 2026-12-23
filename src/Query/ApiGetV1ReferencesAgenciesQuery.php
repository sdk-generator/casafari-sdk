<?php
declare(strict_types=1);

namespace CasafariSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ApiGetV1ReferencesAgenciesQuery extends QueryParams
{
    #[Required]
    public string $name;
}
