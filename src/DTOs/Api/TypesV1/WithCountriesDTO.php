<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api\TypesV1;

final class WithCountriesDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'countries',
    'name',
];

    /**
     * List of countries where the type is available.
     */
    public \TypedArray\StringArray $countries;
    /**
     * Type name.
     */
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'countries' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->countries = $list : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
