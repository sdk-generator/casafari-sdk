<?php
declare(strict_types=1);

namespace CasafariSDK\DTO;

use \CasafariSDK\Collections\{
    ApiSearchNewDevelopmentComparablesResponseV2DvfResults, ApiSearchNewDevelopmentComparablesResponseV2Results,
    ApiSearchNewDevelopmentComparablesResponseV2TransactionalData
};
use \SDKRuntime\Attributes\{Format, NullableField, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ApiSearchNewDevelopmentComparablesResponseV2 extends DTO
{
    #[Required, Pattern('^(?:[a-z0-9.+-]*)://(?:[^\\s:@/]+(?::[^\\s:@/]*)?@)?(?:(?:0|25[0-5]|2[0-4][0-9]|1[0-9]?[0-9]?|[1-9][0-9]?)(?:\\.(?:0|25[0-5]|2[0-4][0-9]|1[0-9]?[0-9]?|[1-9][0-9]?)){3}|\\[[0-9a-f:.]+\\]|([a-z¡-￿0-9](?:[a-z¡-￿0-9-]{0,61}[a-z¡-￿0-9])?(?:\\.(?!-)[a-z¡-￿0-9-]{1,63}(?<!-))*\\.(?!-)(?:[a-z¡-￿-]{2,63}|xn--[a-z0-9]{1,59})(?<!-)\\.?|localhost))(?::[0-9]{1,5})?(?:[/?#][^\\s]*)?\\z'), Format('uri'), NullableField]
    public ?string $casafari_link;

    public ApiSearchNewDevelopmentComparablesResponseV2DvfResults $dvf_results;

    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2EstimatedPrices $estimated_prices;

    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2Gap $gap;

    #[Required]
    public ApiSearchNewDevelopmentComparablesResponseV2Results $results;

    #[Required, NullableField]
    public ?ApiSearchNewDevelopmentComparablesResponseV2Statistics $statistics;

    public ?ApiSearchNewDevelopmentComparablesResponseV2TransactionalData $transactional_data;

    public ?int $valuation_id;
}
