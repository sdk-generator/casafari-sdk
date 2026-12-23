<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Integers;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class UserManagementAccessResponse extends DTO
{
    #[Required, Items(min: 1)]
    public Integers $allowed_locations;

    #[Required]
    public string $company_id;

    #[Required, Items(min: 1)]
    public Integers $country_ids;

    #[Required]
    public int $user_id;
}
