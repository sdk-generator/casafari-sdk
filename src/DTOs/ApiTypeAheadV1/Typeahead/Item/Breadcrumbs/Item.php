<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiTypeAheadV1\Typeahead\Item\Breadcrumbs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public int $location_id;

    #[Required]
    public string $name;
}
