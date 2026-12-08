<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\Api\V1\References\Sources;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
    'locationId',
];
    public const array OPERATION_FIELDS = [
    'query' => [
        'locationId' => 'locationId',
    ],
];

    public int $locationId;

    public function __construct(int $locationId)
    {
        $this->locationId = $locationId;
        $this->validateLevel('request');
    }
}
