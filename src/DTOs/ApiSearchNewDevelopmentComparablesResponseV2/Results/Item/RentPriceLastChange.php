<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2\Results\Item;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class RentPriceLastChange extends DTO
{
    #[Required, Format('date')]
    public string $change_date;

    #[Required]
    public int $new_value;

    #[Required]
    public int $old_value;
}
