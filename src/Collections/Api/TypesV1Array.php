<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api;

/** @extends \TypedArray\TypedArray<\CasafariSDK\DTOs\Api\TypesV1> */
final class TypesV1Array extends \TypedArray\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\Api\TypesV1::class;
}
