<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

/** @extends \TypedArray\TypedArray<\CasafariSDK\Enums\CountryCodesEnum> */
final class CountryCodesEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\CountryCodesEnum::class;
}
