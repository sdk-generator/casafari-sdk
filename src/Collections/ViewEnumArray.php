<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

/** @extends \TypedArray\TypedArray<\CasafariSDK\Enums\ViewEnum> */
final class ViewEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\ViewEnum::class;
}
