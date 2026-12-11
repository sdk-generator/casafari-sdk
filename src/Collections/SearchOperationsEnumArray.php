<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

/** @extends \TypedArray\TypedArray<\CasafariSDK\Enums\SearchOperationsEnum> */
final class SearchOperationsEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\SearchOperationsEnum::class;
}
