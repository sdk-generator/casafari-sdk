<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Enums\Language;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiAIBuilderRequestV2 extends DTO
{
    public ?ApiAIBuilderRequestV2Agent $agent;

    public ?string $external_ref;

    public Language $language;

    #[Required]
    public int $valuation_id;
}
