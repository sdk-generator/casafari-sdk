<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\MarketAnalyticsApi\Error;

/**
 * ErrorResponse
 *
 * Represent error response schema.
 */
final class Response extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
    'message',
];

    public ?string $details;
    public ?\TypedArray\StringArray $errors;
    public string $message;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'details' => $value === null || is_string($value) ? $this->details = $value : parent::assignMember($name, $value),
            'errors' => $value === null ? $this->errors = null : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->errors = $list : parent::assignMember($name, $value)),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
