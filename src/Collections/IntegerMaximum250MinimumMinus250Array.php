<?php
declare(strict_types=1);

namespace CasafariSDK\Collections;

/** @extends \TypedArray\TypedArray<int> */
final class IntegerMaximum250MinimumMinus250Array extends \TypedArray\TypedArray
{
    protected string $expected_type = 'integer';
    protected array $item_rules = [
    'maximum' => 250.0,
    'minimum' => -250.0,
];
}
