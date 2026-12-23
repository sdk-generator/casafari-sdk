<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\ApiCreateSmartLinkRequestV1;

use \CasafariSDK\Collections\ApiCreateSmartLinkRequestV1SettingsComponentsToInclude;
use \CasafariSDK\Enums\Language2;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Settings extends DTO
{
    #[Length(max: 9)]
    public string $brand_color;

    public ApiCreateSmartLinkRequestV1SettingsComponentsToInclude $components_to_include;

    public bool $is_hide_source;

    public bool $is_indexing_by_search_engine;

    #[Required]
    public Language2 $language;
}
