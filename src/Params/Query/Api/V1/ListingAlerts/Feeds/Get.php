<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\Api\V1\ListingAlerts\Feeds;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
    'query' => [
        'filter' => 'filter',
        'only_self' => 'only_self',
    ],
];

    public ?bool $filter;
    public ?bool $only_self;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $filter = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $only_self = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($filter !== \SDKGenerator\Runtime\Omitted::Value) { $this->filter = $filter; }
        if ($only_self !== \SDKGenerator\Runtime\Omitted::Value) { $this->only_self = $only_self; }
        $this->validateLevel('request');
    }
}
