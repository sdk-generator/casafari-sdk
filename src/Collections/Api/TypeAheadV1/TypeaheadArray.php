<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\TypeAheadV1;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\Api\TypeAheadV1\TypeaheadDTO> */
final class TypeaheadArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\Api\TypeAheadV1\TypeaheadDTO::class;
}
