<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV1SalePriceHistoryItem extends DTO
{
    #[Required, Format('date')]
    public string $date_end;

    #[Required, Format('date')]
    public string $date_start;

    #[Required]
    public int $sale_price_new;

    #[Required]
    public int $sale_price_old;
}
