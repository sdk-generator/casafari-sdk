<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{ApiGetLocationsV1Coordinates, Strings};
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class ApiGetLocationsV1 extends DTO
{
    #[Items(min: 4)]
    public ApiGetLocationsV1Coordinates $coordinates;

    public string $lang;

    public string $name;

    #[Items(max: 15)]
    public Strings $zip_codes;
}
