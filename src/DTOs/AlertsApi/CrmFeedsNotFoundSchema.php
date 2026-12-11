<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\AlertsApi;

/**
 * CrmFeedsNotFoundSchema
 */
final class CrmFeedsNotFoundSchema extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'detail',
    'feed_ids',
];

    public string $detail;
    public \TypedArray\StringArray $feed_ids;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'detail' => is_string($value) ? $this->detail = $value : parent::assignMember($name, $value),
            'feed_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->feed_ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
