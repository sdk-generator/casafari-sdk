<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTO\UserManagementValidationError;
use \TypedArray\TypedCollection;

final class UserManagementHTTPValidationErrorDetail extends TypedCollection
{
    protected UserManagementValidationError $type;
}
