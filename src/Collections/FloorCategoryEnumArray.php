<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

/** @extends \TypedArray\TypedArray<\CasafariSDK\Enums\FloorCategoryEnum> */
final class FloorCategoryEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\FloorCategoryEnum::class;
}
