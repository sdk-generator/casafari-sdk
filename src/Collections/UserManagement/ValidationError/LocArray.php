<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\UserManagement\ValidationError;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\UserManagement\ValidationError\LocDTO> */
final class LocArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\UserManagement\ValidationError\LocDTO::class;
}
