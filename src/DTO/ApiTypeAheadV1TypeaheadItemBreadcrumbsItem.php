<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiTypeAheadV1TypeaheadItemBreadcrumbsItem extends DTO
{
    #[Required]
    public int $location_id;

    #[Required]
    public string $name;
}
