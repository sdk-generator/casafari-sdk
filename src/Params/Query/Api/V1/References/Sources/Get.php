<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\Api\V1\References\Sources;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
    'locationId',
];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public int $locationId;

    public function __construct(int $locationId)
    {
        $this->locationId = $locationId;
        $this->validateLevel('request');
    }
}
