<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UserManagementLoginRequestSchema extends DTO
{
    #[Required]
    public string $email;

    #[Required, Length(min: 1)]
    public string $password;
}
