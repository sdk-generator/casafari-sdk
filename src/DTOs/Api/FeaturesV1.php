<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api;

final class FeaturesV1 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'group',
    'names',
];

    /**
     * Name of the group of features.
     */
    public string $group;
    /**
     * List of feature names that belong to a specific group.
     */
    public \TypedArray\StringArray $names;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'group' => is_string($value) ? $this->group = $value : parent::assignMember($name, $value),
            'names' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->names = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
