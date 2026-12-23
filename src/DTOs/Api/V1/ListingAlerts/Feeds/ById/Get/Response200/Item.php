<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api\V1\ListingAlerts\Feeds\ById\Get\Response200;

use \CasafariSDK\DTOs\ApiAlertDocumentsV1;
use \SDKRuntime\Attributes\{Format, NullableField};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $count;

    #[Format('uri'), NullableField]
    public ?string $next;

    #[Format('uri'), NullableField]
    public ?string $previous;

    public ApiAlertDocumentsV1 $results;
}
