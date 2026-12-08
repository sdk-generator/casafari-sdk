<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\Api\V2\Properties\Search;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
    'query' => [
        'cursor' => 'cursor',
        'limit' => 'limit',
        'order' => 'order',
        'order_by' => 'order_by',
        'pagination_state_id' => 'pagination_state_id',
    ],
];

    protected const array VALIDATION = [
    'limit' => [
        'maximum' => 100.0,
    ],
    'pagination_state_id' => [
        'format' => 'uuid',
    ],
];

    public ?string $cursor;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?\CasafariSDK\Enums\Api\V2\Properties\Search\Post\Query\QueryOrderEnum $order;
    public ?\CasafariSDK\Enums\Api\V2\Properties\Search\Post\Query\OrderByEnum $order_by;
    public ?string $pagination_state_id {
        set {
            $this->assigning('pagination_state_id', $value);
            $this->pagination_state_id = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $cursor = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \CasafariSDK\Enums\Api\V2\Properties\Search\Post\Query\QueryOrderEnum|null|\SDKGenerator\Runtime\Omitted $order = \SDKGenerator\Runtime\Omitted::Value, \CasafariSDK\Enums\Api\V2\Properties\Search\Post\Query\OrderByEnum|null|\SDKGenerator\Runtime\Omitted $order_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $pagination_state_id = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($cursor !== \SDKGenerator\Runtime\Omitted::Value) { $this->cursor = $cursor; }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) { $this->limit = $limit; }
        if ($order !== \SDKGenerator\Runtime\Omitted::Value) { $this->order = $order; }
        if ($order_by !== \SDKGenerator\Runtime\Omitted::Value) { $this->order_by = $order_by; }
        if ($pagination_state_id !== \SDKGenerator\Runtime\Omitted::Value) { $this->pagination_state_id = $pagination_state_id; }
        $this->validateLevel('request');
    }
}
