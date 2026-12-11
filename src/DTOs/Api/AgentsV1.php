<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api;

final class AgentsV1 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'agents',
];

    /**
     * The list of suggested agents.
     */
    public \TypedArray\StringArray $agents;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'agents' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->agents = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
