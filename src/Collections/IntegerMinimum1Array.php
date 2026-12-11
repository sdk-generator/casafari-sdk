<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

/** @extends \TypedArray\TypedArray<int> */
final class IntegerMinimum1Array extends \TypedArray\TypedArray
{
    protected string $expected_type = 'integer';
    protected array $item_rules = [
    'minimum' => 1.0,
];
}
