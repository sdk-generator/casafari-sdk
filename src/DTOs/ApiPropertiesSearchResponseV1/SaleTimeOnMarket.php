<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchResponseV1;

use \SDKRuntime\Attributes\{Format, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class SaleTimeOnMarket extends DTO
{
    #[Required, Format('date'), NullableField]
    public ?string $date_end;

    #[Required, Format('date')]
    public string $date_start;

    #[Required]
    public int $days_on_market;

    #[Required]
    public bool $has_untracked_period;
}
