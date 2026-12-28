<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiAIBuilderRequestV2;

use \SDKRuntime\Attributes\{Format, NullableField, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class Agent extends DTO
{
    public ?string $agent_bio;

    #[Pattern('^(?:[a-z0-9.+-]*)://(?:[^\\s:@/]+(?::[^\\s:@/]*)?@)?(?:(?:0|25[0-5]|2[0-4][0-9]|1[0-9]?[0-9]?|[1-9][0-9]?)(?:\\.(?:0|25[0-5]|2[0-4][0-9]|1[0-9]?[0-9]?|[1-9][0-9]?)){3}|\\[[0-9a-f:.]+\\]|([a-z¡-￿0-9](?:[a-z¡-￿0-9-]{0,61}[a-z¡-￿0-9])?(?:\\.(?!-)[a-z¡-￿0-9-]{1,63}(?<!-))*\\.(?!-)(?:[a-z¡-￿-]{2,63}|xn--[a-z0-9]{1,59})(?<!-)\\.?|localhost))(?::[0-9]{1,5})?(?:[/?#][^\\s]*)?\\z'), Format('uri'), NullableField]
    public ?string $agent_webpage;

    #[Format('email'), NullableField]
    public ?string $email;

    #[Required]
    public string $first_name;

    public ?string $instagram;

    public ?string $last_name;

    public ?string $phone;

    #[Pattern('^(?:[a-z0-9.+-]*)://(?:[^\\s:@/]+(?::[^\\s:@/]*)?@)?(?:(?:0|25[0-5]|2[0-4][0-9]|1[0-9]?[0-9]?|[1-9][0-9]?)(?:\\.(?:0|25[0-5]|2[0-4][0-9]|1[0-9]?[0-9]?|[1-9][0-9]?)){3}|\\[[0-9a-f:.]+\\]|([a-z¡-￿0-9](?:[a-z¡-￿0-9-]{0,61}[a-z¡-￿0-9])?(?:\\.(?!-)[a-z¡-￿0-9-]{1,63}(?<!-))*\\.(?!-)(?:[a-z¡-￿-]{2,63}|xn--[a-z0-9]{1,59})(?<!-)\\.?|localhost))(?::[0-9]{1,5})?(?:[/?#][^\\s]*)?\\z'), Format('uri'), NullableField]
    public ?string $photo_url;

    public ?string $shop_name;

    public ?string $telegram;

    public ?string $whatsapp;
}
