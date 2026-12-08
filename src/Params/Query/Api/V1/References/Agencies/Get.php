<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\Api\V1\References\Agencies;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
    'name',
];
    public const array OPERATION_FIELDS = [
    'query' => [
        'name' => 'name',
    ],
];

    public string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
        $this->validateLevel('request');
    }
}
