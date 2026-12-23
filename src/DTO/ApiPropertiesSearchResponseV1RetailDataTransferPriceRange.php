<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV1RetailDataTransferPriceRange extends DTO
{
    #[Required, NullableField]
    public ?int $gte;

    #[Required, NullableField]
    public ?int $lte;
}
