<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{Format, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class MarketAnalyticsApiapiSchemaRangesDateRangeSchema3 extends DTO
{
    #[Format('date'), NullableField]
    public ?string $max;

    #[Required, Format('date'), NullableField]
    public ?string $min;
}
