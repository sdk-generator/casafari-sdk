<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

/** @extends \TypedArray\TypedArray<int> */
final class IntegerMaximum2147483647Minimum1Array extends \TypedArray\TypedArray
{
    protected string $expected_type = 'integer';
    protected array $item_rules = [
    'maximum' => 2147483647.0,
    'minimum' => 1.0,
];
}
