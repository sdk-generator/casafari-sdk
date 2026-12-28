<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{StringMap, ValueMap};
use \CasafariSDK\Collections\UserManagementAccessRequest\Headers;
use \CasafariSDK\Enums\{UserManagementHTTPMethod, UserManagementServiceEnum};
use \SDKRuntime\Attributes\{Format, Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class UserManagementAccessRequest extends DTO
{
    #[Required]
    public string $endpoint_name;

    #[Required]
    public Headers $headers;

    #[Required]
    public UserManagementHTTPMethod $method;

    #[Required, NullableField]
    public ?StringMap $params;

    #[Required, NullableField]
    public ?ValueMap $query;

    #[Required]
    public UserManagementServiceEnum $service_name;

    #[Required, Format('uri'), Length(min: 1, max: 2083)]
    public string $url;
}
