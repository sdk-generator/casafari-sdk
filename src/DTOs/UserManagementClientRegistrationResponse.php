<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\Strings;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UserManagementClientRegistrationResponse extends DTO
{
    #[Required]
    public string $client_id;

    #[Required]
    public int $client_id_issued_at;

    public ?string $client_name;

    public ?string $client_secret;

    public ?int $client_secret_expires_at;

    #[Required]
    public Strings $grant_types;

    #[Required]
    public Strings $redirect_uris;

    #[Required]
    public Strings $response_types;

    #[Required]
    public string $token_endpoint_auth_method;
}
