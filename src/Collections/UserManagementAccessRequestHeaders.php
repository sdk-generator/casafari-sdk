<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

use \TypedArray\TypedMap;

final class UserManagementAccessRequestHeaders extends TypedMap
{
    /** @var string|array<array-key, mixed> */
    protected string|array $type;
}
