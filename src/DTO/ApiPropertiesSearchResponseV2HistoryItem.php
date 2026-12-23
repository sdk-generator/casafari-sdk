<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV2HistoryItem extends DTO
{
    #[Required, Format('date')]
    public string $changed_at;

    #[Required]
    public string $rent_currency;

    #[Required]
    public int $rent_price;

    #[Required]
    public string $sale_currency;

    #[Required]
    public int $sale_price;
}
