<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiComparablesPricesV1 extends DTO
{
    #[Required]
    public ApiComparablesPricesV1EstimatedPrices $estimated_prices;

    #[Required, NullableField]
    public ?ApiComparablesPricesV1Statistics $statistics;
}
