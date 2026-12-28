<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class UserManagementClientRegistrationRequest extends DTO
{
    #[Length(max: 150), NullableField]
    public ?string $client_name;

    public Strings $grant_types;

    public Strings $redirect_uris;

    public Strings $response_types;

    public string $token_endpoint_auth_method;
}
