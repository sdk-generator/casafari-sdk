<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api\V1\Properties\Search\Post\Response200;

use \CasafariSDK\DTOs\ApiPropertiesSearchResponseV1;
use \SDKRuntime\Attributes\{Format, NullableField};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $count;

    #[Format('uri'), NullableField]
    public ?string $next;

    #[Format('uri'), NullableField]
    public ?string $previous;

    public ApiPropertiesSearchResponseV1 $results;
}
