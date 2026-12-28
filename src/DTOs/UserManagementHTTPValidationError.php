<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\UserManagementValidationErrorArray;
use \SDKRuntime\Models\DTO;

final class UserManagementHTTPValidationError extends DTO
{
    public UserManagementValidationErrorArray $detail;
}
