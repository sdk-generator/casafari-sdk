<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api;

final class CreateSmartLinkRequestV1 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'primary_listing_ids',
    'settings',
    'user',
];

    protected const array VALIDATION = [
    'primary_listing_ids' => [
        'minItems' => 1,
        'maxItems' => 10,
    ],
];

    public \CasafariSDK\DTOs\Api\CreateSmartLinkRequestV1\CompanyDTO $company;
    /**
     * List of primary listing ids to include in the smart link.
     */
    public \TypedArray\IntegerArray $primary_listing_ids {
        set {
            $this->assigning('primary_listing_ids', $value);
            $this->primary_listing_ids = $value;
        }
    }
    public \CasafariSDK\DTOs\Api\CreateSmartLinkRequestV1\SettingsDTO $settings;
    public \CasafariSDK\DTOs\Api\CreateSmartLinkRequestV1\UserDTO $user;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'primary_listing_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->primary_listing_ids = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
