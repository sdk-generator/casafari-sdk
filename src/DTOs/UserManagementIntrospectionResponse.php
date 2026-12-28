<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\Collections\{Integers, Strings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UserManagementIntrospectionResponse extends DTO
{
    #[Required]
    public bool $active;

    public ?Integers $allowed_locations;

    public ?string $aud;

    public ?string $client_id;

    public ?Integers $country_ids;

    public ?int $exp;

    public ?Strings $mcp_tools;

    public ?string $scope;

    public ?string $sub;

    public ?string $token_type;
}
