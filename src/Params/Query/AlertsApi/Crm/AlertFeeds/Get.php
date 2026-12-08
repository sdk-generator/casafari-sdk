<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\AlertsApi\Crm\AlertFeeds;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
    'query' => [
        'cursor' => 'cursor',
        'limit' => 'limit',
    ],
];

    protected const array VALIDATION = [
    'limit' => [
        'minimum' => 1.0,
        'maximum' => 100.0,
    ],
];

    public ?string $cursor;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $cursor = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($cursor !== \SDKGenerator\Runtime\Omitted::Value) { $this->cursor = $cursor; }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) { $this->limit = $limit; }
        $this->validateLevel('request');
    }
}
