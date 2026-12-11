<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api;

final class ConditionsV1 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'conditions',
];

    /**
     * List of condition names.
     */
    public \TypedArray\StringArray $conditions;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'conditions' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->conditions = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
