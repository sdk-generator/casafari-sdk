<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApi;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\AlertsApi\ValidationError> */
final class ValidationErrorArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\AlertsApi\ValidationError::class;
}
