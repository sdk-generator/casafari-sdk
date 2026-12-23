<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UserManagementBodyIntrospectOauthIntrospectPost extends DTO
{
    #[Required]
    public string $client_id;

    #[Required]
    public string $client_secret;

    #[Required]
    public string $token;
}
