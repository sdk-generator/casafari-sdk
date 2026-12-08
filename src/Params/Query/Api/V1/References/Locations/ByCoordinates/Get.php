<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\Api\V1\References\Locations\ByCoordinates;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
    'latitude',
    'longitude',
];
    public const array OPERATION_FIELDS = [
    'query' => [
        'lang' => 'lang',
        'latitude' => 'latitude',
        'longitude' => 'longitude',
    ],
];

    protected const array VALIDATION = [
    'latitude' => [
        'minimum' => -90.0,
        'maximum' => 90.0,
    ],
    'longitude' => [
        'minimum' => -180.0,
        'maximum' => 180.0,
    ],
];

    public ?string $lang;
    public float $latitude {
        set {
            $this->assigning('latitude', $value);
            $this->latitude = $value;
        }
    }
    public float $longitude {
        set {
            $this->assigning('longitude', $value);
            $this->longitude = $value;
        }
    }

    public function __construct(float $latitude, float $longitude, string|null|\SDKGenerator\Runtime\Omitted $lang = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($lang !== \SDKGenerator\Runtime\Omitted::Value) { $this->lang = $lang; }
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->validateLevel('request');
    }
}
