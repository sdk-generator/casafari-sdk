<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiPropertiesSearchResponseV2\RentStatusHistory;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Format('date')]
    public string $date_end;

    #[Required, Format('date')]
    public string $date_start;

    #[Required]
    public string $rent_status_new;

    #[Required]
    public string $rent_status_old;
}
