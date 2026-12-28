<?php
declare(strict_types=1);

namespace CasafariSDK\Query\Api\V1\References\Sources;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public int $locationId;
}
