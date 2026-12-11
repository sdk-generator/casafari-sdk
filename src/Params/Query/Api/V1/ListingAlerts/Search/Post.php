<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\Api\V1\ListingAlerts\Search;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
    'limit' => [
        'maximum' => 100.0,
    ],
    'offset' => [
        'maximum' => 50000.0,
    ],
];

    public ?\CasafariSDK\Enums\AlertSubtypeEnum $alert_subtype;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }
    public ?\CasafariSDK\Enums\OrderBy\ByIdEnum $order_by;

    public function __construct(\CasafariSDK\Enums\AlertSubtypeEnum|null|\SDKGenerator\Runtime\Omitted $alert_subtype = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \CasafariSDK\Enums\OrderBy\ByIdEnum|null|\SDKGenerator\Runtime\Omitted $order_by = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($alert_subtype !== \SDKGenerator\Runtime\Omitted::Value) { $this->alert_subtype = $alert_subtype; }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) { $this->limit = $limit; }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) { $this->offset = $offset; }
        if ($order_by !== \SDKGenerator\Runtime\Omitted::Value) { $this->order_by = $order_by; }
        $this->validateLevel('request');
    }
}
