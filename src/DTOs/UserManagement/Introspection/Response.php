<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\UserManagement\Introspection;

/**
 * IntrospectionResponse
 */
final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'active',
];

    public bool $active;
    public ?\TypedArray\IntegerArray $allowed_locations;
    public ?string $aud;
    public ?string $client_id;
    public ?\TypedArray\IntegerArray $country_ids;
    public ?int $exp;
    public ?\TypedArray\StringArray $mcp_tools;
    public ?string $scope;
    public ?string $sub;
    public ?string $token_type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'active' => is_bool($value) ? $this->active = $value : parent::assignMember($name, $value),
            'allowed_locations' => $value === null ? $this->allowed_locations = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->allowed_locations = $list : parent::assignMember($name, $value)),
            'aud' => $value === null || is_string($value) ? $this->aud = $value : parent::assignMember($name, $value),
            'client_id' => $value === null || is_string($value) ? $this->client_id = $value : parent::assignMember($name, $value),
            'country_ids' => $value === null ? $this->country_ids = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->country_ids = $list : parent::assignMember($name, $value)),
            'exp' => $value === null || is_int($value) ? $this->exp = $value : parent::assignMember($name, $value),
            'mcp_tools' => $value === null ? $this->mcp_tools = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->mcp_tools = $list : parent::assignMember($name, $value)),
            'scope' => $value === null || is_string($value) ? $this->scope = $value : parent::assignMember($name, $value),
            'sub' => $value === null || is_string($value) ? $this->sub = $value : parent::assignMember($name, $value),
            'token_type' => $value === null || is_string($value) ? $this->token_type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
