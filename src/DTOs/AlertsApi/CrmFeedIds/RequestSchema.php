<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\AlertsApi\CrmFeedIds;

/**
 * CrmFeedIdsRequestSchema
 */
final class RequestSchema extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'feed_ids',
];

    protected const array VALIDATION = [
    'feed_ids' => [
        'minItems' => 1,
        'maxItems' => 100,
    ],
];

    public \TypedArray\StringArray $feed_ids {
        set {
            $this->assigning('feed_ids', $value);
            $this->feed_ids = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'feed_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->feed_ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
