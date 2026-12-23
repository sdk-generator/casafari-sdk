<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchResponseV1\RentPriceHistory;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Format('date')]
    public string $date_end;

    #[Required, Format('date')]
    public string $date_start;

    #[Required]
    public int $rent_price_new;

    #[Required]
    public int $rent_price_old;
}
