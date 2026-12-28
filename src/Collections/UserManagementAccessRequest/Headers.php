<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\UserManagementAccessRequest;

use \TypedArray\TypedMap;

final class Headers extends TypedMap
{
    /** @var string|array<array-key, mixed> */
    protected string|array $type;
}
