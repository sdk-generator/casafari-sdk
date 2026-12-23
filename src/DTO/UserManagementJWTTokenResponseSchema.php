<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UserManagementJWTTokenResponseSchema extends DTO
{
    #[Required]
    public string $access_token;

    #[Required]
    public string $refresh_token;
}
