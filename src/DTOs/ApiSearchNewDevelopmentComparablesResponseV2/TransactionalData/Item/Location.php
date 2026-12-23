<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiSearchNewDevelopmentComparablesResponseV2\TransactionalData\Item;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Location extends DTO
{
    #[Required]
    public string $administrative_level;

    #[Required]
    public int $location_id;

    #[Required]
    public string $name;

    public Strings $zip_codes;
}
