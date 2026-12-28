<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Strings;
use \CasafariSDK\Collections\ApiGetLocationsV1\Coordinates;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ApiGetLocationsV1 extends DTO
{
    #[Length(min: 4)]
    public Coordinates $coordinates;

    public string $lang;

    public string $name;

    #[Length(max: 15)]
    public Strings $zip_codes;
}
