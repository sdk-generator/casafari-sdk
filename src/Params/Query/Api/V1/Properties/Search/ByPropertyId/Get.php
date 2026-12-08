<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\Api\V1\Properties\Search\ByPropertyId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
    'query' => [
        'limit' => 'limit',
        'offset' => 'offset',
    ],
];

    public ?int $limit;
    public ?int $offset;

    public function __construct(int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) { $this->limit = $limit; }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) { $this->offset = $offset; }
        $this->validateLevel('request');
    }
}
