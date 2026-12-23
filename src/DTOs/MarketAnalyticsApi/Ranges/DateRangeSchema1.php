<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\MarketAnalyticsApi\Ranges;

use \SDKRuntime\Attributes\{Format, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class DateRangeSchema1 extends DTO
{
    #[Format('date'), NullableField]
    public ?string $max;

    #[Required, Format('date'), NullableField]
    public ?string $min;
}
