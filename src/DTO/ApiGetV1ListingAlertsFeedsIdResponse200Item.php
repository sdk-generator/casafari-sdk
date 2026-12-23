<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{Format, NullableField};
use \SDKRuntime\Models\DTO;

final class ApiGetV1ListingAlertsFeedsIdResponse200Item extends DTO
{
    public int $count;

    #[Format('uri'), NullableField]
    public ?string $next;

    #[Format('uri'), NullableField]
    public ?string $previous;

    public ApiAlertDocumentsV1 $results;
}
