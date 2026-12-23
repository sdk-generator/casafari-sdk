<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \stdClass;
use \CasafariSDK\Collections\UserManagementValidationErrorLoc;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UserManagementValidationError extends DTO
{
    public stdClass $ctx;

    public mixed $input;

    #[Required]
    public UserManagementValidationErrorLoc $loc;

    #[Required]
    public string $msg;

    #[Required]
    public string $type;
}
