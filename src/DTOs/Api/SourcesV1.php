<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api;

final class SourcesV1 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'domains',
];

    /**
     * The domain urls.
     */
    public \TypedArray\StringArray $domains;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'domains' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->domains = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
