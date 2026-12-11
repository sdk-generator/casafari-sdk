<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Statuses;

/** @extends \TypedArray\TypedArray<\CasafariSDK\Enums\Statuses\FiltersSchemaEnum> */
final class FiltersSchemaEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\Statuses\FiltersSchemaEnum::class;
}
