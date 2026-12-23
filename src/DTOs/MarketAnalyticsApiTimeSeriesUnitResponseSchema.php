<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\{Format, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiTimeSeriesUnitResponseSchema extends DTO
{
    #[Required, Format('date')]
    public string $date_start;

    #[Required, NullableField]
    public ?float $value;
}
