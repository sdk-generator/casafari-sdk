<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class ApiPropertiesSearchResponseV2SaleStatusHistoryItem extends DTO
{
    #[Required, Format('date')]
    public string $date_end;

    #[Required, Format('date')]
    public string $date_start;

    #[Required]
    public string $sale_status_new;

    #[Required]
    public string $sale_status_old;
}
