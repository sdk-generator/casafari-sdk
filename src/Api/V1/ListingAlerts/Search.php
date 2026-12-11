<?php
declare(strict_types=1);

namespace CasafariSDK\Api\V1\ListingAlerts;

final class Search extends \CasafariSDK\CasafariAPISDK
{
    /** POST /api/v1/listing-alerts/search [operationId: api__post__v1__listing-alerts__search] */
    /**
     * Search alerts (v1)
     *
     * Returns paginated list of alerts (by requested parameters) for currently authenticated user.
     */
    public static function post(\CasafariSDK\DTOs\Api\AlertsSearchFilterV1|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\CasafariSDK\Params\Query\Api\V1\ListingAlerts\Search\Post $query = null): \CasafariSDK\Collections\Responses\Api\V1\ListingAlerts\Search\Post\ListingAlertsSearchResponseArray
    {
        return self::client()->resource(\CasafariSDK\Resources\Api\V1\ListingAlerts\Search::class)->post($body, $query);
    }

}
