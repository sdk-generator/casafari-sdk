<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UserManagementJWTRefreshTokenResponseSchema extends DTO
{
    #[Required]
    public string $access_token;
}
