<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\UserManagement;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\UserManagement\ValidationError> */
final class ValidationErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\UserManagement\ValidationError::class;
}
