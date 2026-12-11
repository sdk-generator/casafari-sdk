<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApi\ValidationError;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\AlertsApi\ValidationError\LocDTO> */
final class LocArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\AlertsApi\ValidationError\LocDTO::class;
}
