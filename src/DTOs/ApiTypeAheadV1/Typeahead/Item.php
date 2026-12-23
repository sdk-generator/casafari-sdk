<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiTypeAheadV1\Typeahead;

use \CasafariSDK\Collections\ApiTypeAheadV1TypeaheadItemBreadcrumbs;
use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, NullableField]
    public ?string $administrative_level;

    #[Required]
    public ApiTypeAheadV1TypeaheadItemBreadcrumbs $breadcrumbs;

    #[Required]
    public int $location_id;

    #[Required, Length(max: 256)]
    public string $matched_name;

    #[Required]
    public string $name;
}
