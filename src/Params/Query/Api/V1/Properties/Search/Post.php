<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\Api\V1\Properties\Search;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
    'query' => [
        'limit' => 'limit',
        'offset' => 'offset',
        'order' => 'order',
        'order_by' => 'order_by',
    ],
];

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
    public ?\CasafariSDK\Enums\Api\V1\Properties\Search\Post\Query\QueryOrderEnum $order;
    public ?\CasafariSDK\Enums\Api\V1\Properties\Search\Post\Query\OrderByEnum $order_by;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \CasafariSDK\Enums\Api\V1\Properties\Search\Post\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, \CasafariSDK\Enums\Api\V1\Properties\Search\Post\Query\OrderByEnum|null|\SDKGenerator\Runtime\Omitted $order_by = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) { $this->limit = $limit; }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) { $this->offset = $offset; }
        if ($order !== \SDKGenerator\Runtime\Omitted::Value) { $this->order = $order; }
        if ($order_by !== \SDKGenerator\Runtime\Omitted::Value) { $this->order_by = $order_by; }
        $this->validateLevel('request');
    }
}
