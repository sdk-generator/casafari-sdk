<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiCreateSmartLinkRequestV1;

use \SDKRuntime\Attributes\{Format, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class User extends DTO
{
    public string $about_me;

    #[Required, Format('email')]
    public string $email;

    #[Required]
    public string $first_name;

    #[Required]
    public string $last_name;

    #[Required]
    public string $phone;

    #[Pattern('^(?:[a-z0-9.+-]*)://(?:[^\\s:@/]+(?::[^\\s:@/]*)?@)?(?:(?:0|25[0-5]|2[0-4][0-9]|1[0-9]?[0-9]?|[1-9][0-9]?)(?:\\.(?:0|25[0-5]|2[0-4][0-9]|1[0-9]?[0-9]?|[1-9][0-9]?)){3}|\\[[0-9a-f:.]+\\]|([a-z¡-￿0-9](?:[a-z¡-￿0-9-]{0,61}[a-z¡-￿0-9])?(?:\\.(?!-)[a-z¡-￿0-9-]{1,63}(?<!-))*\\.(?!-)(?:[a-z¡-￿-]{2,63}|xn--[a-z0-9]{1,59})(?<!-)\\.?|localhost))(?::[0-9]{1,5})?(?:[/?#][^\\s]*)?\\z'), Format('uri')]
    public string $photo_url;
}
