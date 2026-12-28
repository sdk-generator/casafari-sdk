<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Integers;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UserManagementAccessResponse extends DTO
{
    #[Required, Length(min: 1)]
    public Integers $allowed_locations;

    #[Required]
    public string $company_id;

    #[Required, Length(min: 1)]
    public Integers $country_ids;

    #[Required]
    public int $user_id;
}
