<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\UserManagementHTTPValidationErrorDetail;
use \SDKRuntime\Models\DTO;

final class UserManagementHTTPValidationError extends DTO
{
    public UserManagementHTTPValidationErrorDetail $detail;
}
