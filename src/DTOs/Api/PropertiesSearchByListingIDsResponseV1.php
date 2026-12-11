<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api;

final class PropertiesSearchByListingIDsResponseV1 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'listing_ids',
    'property_id',
];

    /**
     * List of listing IDs.
     */
    public \CasafariSDK\Collections\IntegerMaximum2147483647Minimum1Array $listing_ids;
    /**
     * ID of the property.
     */
    public int $property_id;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'listing_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \CasafariSDK\Collections\IntegerMaximum2147483647Minimum1Array::class, 'int')) !== null ? $this->listing_ids = $list : parent::assignMember($name, $value),
            'property_id' => is_int($value) ? $this->property_id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
