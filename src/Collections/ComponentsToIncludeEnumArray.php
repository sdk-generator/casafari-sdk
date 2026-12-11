<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

/** @extends \TypedArray\TypedArray<\CasafariSDK\Enums\ComponentsToIncludeEnum> */
final class ComponentsToIncludeEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\ComponentsToIncludeEnum::class;
}
