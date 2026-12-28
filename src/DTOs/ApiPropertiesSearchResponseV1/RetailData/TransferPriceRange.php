<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\RetailData;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class TransferPriceRange extends DTO
{
    #[Required, NullableField]
    public ?int $gte;

    #[Required, NullableField]
    public ?int $lte;
}
