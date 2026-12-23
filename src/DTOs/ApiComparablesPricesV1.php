<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\DTOs\ApiComparablesPricesV1\{EstimatedPrices, Statistics};
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ApiComparablesPricesV1 extends DTO
{
    #[Required]
    public EstimatedPrices $estimated_prices;

    #[Required, NullableField]
    public ?Statistics $statistics;
}
