<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Statuses;

/** @extends \TypedArray\TypedArray<\CasafariSDK\Enums\Statuses\V1FilterEnum> */
final class V1FilterEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\Statuses\V1FilterEnum::class;
}
