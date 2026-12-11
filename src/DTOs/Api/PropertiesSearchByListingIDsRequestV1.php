<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api;

final class PropertiesSearchByListingIDsRequestV1 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'listing_ids',
];

    protected const array VALIDATION = [
    'listing_ids' => [
        'maxItems' => 100,
    ],
];

    /**
     * List of listing IDs.
     */
    public \CasafariSDK\Collections\IntegerMinimum1Array $listing_ids {
        set {
            $this->assigning('listing_ids', $value);
            $this->listing_ids = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'listing_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \CasafariSDK\Collections\IntegerMinimum1Array::class, 'int')) !== null ? $this->listing_ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
