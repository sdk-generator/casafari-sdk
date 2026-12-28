<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \CasafariSDK\DTOs\UserManagementValidationError;
use \TypedArray\TypedCollection;

final class UserManagementValidationErrorArray extends TypedCollection
{
    protected UserManagementValidationError $type;
}
