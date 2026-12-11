<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api;

final class AgenciesV1 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'agency_type',
    'name',
    'source_ids',
];

    /**
     * Type of the agency.
     */
    public string $agency_type;
    /**
     * Name of the agency.
     */
    public string $name;
    /**
     * List of source IDs that belongs to the agency.
     */
    public \TypedArray\IntegerArray $source_ids;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'agency_type' => is_string($value) ? $this->agency_type = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'source_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->source_ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
