<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs;

use \CasafariSDK\DTOs\ApiAIBuilderRequestV2\Agent;
use \CasafariSDK\Enums\ApiAIBuilderRequestV2Language;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ApiAIBuilderRequestV2 extends DTO
{
    public ?Agent $agent;

    public ?string $external_ref;

    public ApiAIBuilderRequestV2Language $language;

    #[Required]
    public int $valuation_id;
}
