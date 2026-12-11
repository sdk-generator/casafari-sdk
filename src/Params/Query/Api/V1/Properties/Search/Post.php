<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\Api\V1\Properties\Search;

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
    public ?\CasafariSDK\Enums\OrderEnum $order;
    public ?\CasafariSDK\Enums\OrderBy\PropertiesSearchEnum $order_by;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \CasafariSDK\Enums\OrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, \CasafariSDK\Enums\OrderBy\PropertiesSearchEnum|null|\SDKGenerator\Runtime\Omitted $order_by = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) { $this->limit = $limit; }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) { $this->offset = $offset; }
        if ($order !== \SDKGenerator\Runtime\Omitted::Value) { $this->order = $order; }
        if ($order_by !== \SDKGenerator\Runtime\Omitted::Value) { $this->order_by = $order_by; }
        $this->validateLevel('request');
    }
}
