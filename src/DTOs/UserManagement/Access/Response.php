<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\UserManagement\Access;

/**
 * AccessResponse
 */
final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'allowed_locations',
    'company_id',
    'country_ids',
    'user_id',
];

    protected const array VALIDATION = [
    'allowed_locations' => [
        'minItems' => 1,
    ],
    'country_ids' => [
        'minItems' => 1,
    ],
];

    public \TypedArray\IntegerArray $allowed_locations {
        set {
            $this->assigning('allowed_locations', $value);
            $this->allowed_locations = $value;
        }
    }
    public string $company_id;
    public \TypedArray\IntegerArray $country_ids {
        set {
            $this->assigning('country_ids', $value);
            $this->country_ids = $value;
        }
    }
    public int $user_id;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'allowed_locations' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->allowed_locations = $list : parent::assignMember($name, $value),
            'company_id' => is_string($value) ? $this->company_id = $value : parent::assignMember($name, $value),
            'country_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->country_ids = $list : parent::assignMember($name, $value),
            'user_id' => is_int($value) ? $this->user_id = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
