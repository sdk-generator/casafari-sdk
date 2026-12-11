<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Operation;

/** @extends \TypedArray\TypedArray<\CasafariSDK\Enums\Operation\AlertsApiEnum> */
final class AlertsApiEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\Operation\AlertsApiEnum::class;
}
