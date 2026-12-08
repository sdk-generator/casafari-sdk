<?php
declare(strict_types=1);

namespace CasafariSDK\Params\Query\Api\V1\ListingAlerts\Feeds\ById;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
    'query' => [
        'alert_date_from' => 'alert_date_from',
        'alert_date_to' => 'alert_date_to',
        'alert_subtype' => 'alert_subtype',
        'created_at_from' => 'created_at_from',
        'created_at_to' => 'created_at_to',
        'created_at_with_photos_from' => 'created_at_with_photos_from',
        'created_at_with_photos_to' => 'created_at_with_photos_to',
        'limit' => 'limit',
        'offset' => 'offset',
        'order_by' => 'order_by',
    ],
];

    protected const array VALIDATION = [
    'alert_date_from' => [
        'format' => 'date',
    ],
    'alert_date_to' => [
        'format' => 'date',
    ],
    'created_at_from' => [
        'format' => 'date-time',
    ],
    'created_at_to' => [
        'format' => 'date-time',
    ],
    'created_at_with_photos_from' => [
        'format' => 'date-time',
    ],
    'created_at_with_photos_to' => [
        'format' => 'date-time',
    ],
];

    public ?string $alert_date_from {
        set {
            $this->assigning('alert_date_from', $value);
            $this->alert_date_from = $value;
        }
    }
    public ?string $alert_date_to {
        set {
            $this->assigning('alert_date_to', $value);
            $this->alert_date_to = $value;
        }
    }
    public ?\CasafariSDK\Enums\Api\V1\ListingAlerts\Feeds\ById\Get\Query\AlertSubtypeEnum $alert_subtype;
    public ?string $created_at_from {
        set {
            $this->assigning('created_at_from', $value);
            $this->created_at_from = $value;
        }
    }
    public ?string $created_at_to {
        set {
            $this->assigning('created_at_to', $value);
            $this->created_at_to = $value;
        }
    }
    public ?string $created_at_with_photos_from {
        set {
            $this->assigning('created_at_with_photos_from', $value);
            $this->created_at_with_photos_from = $value;
        }
    }
    public ?string $created_at_with_photos_to {
        set {
            $this->assigning('created_at_with_photos_to', $value);
            $this->created_at_with_photos_to = $value;
        }
    }
    public ?int $limit;
    public ?int $offset;
    public ?\CasafariSDK\Enums\Api\V1\ListingAlerts\Feeds\ById\Get\Query\OrderByEnum $order_by;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $alert_date_from = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $alert_date_to = \SDKGenerator\Runtime\Omitted::Value, \CasafariSDK\Enums\Api\V1\ListingAlerts\Feeds\ById\Get\Query\AlertSubtypeEnum|null|\SDKGenerator\Runtime\Omitted $alert_subtype = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $created_at_from = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $created_at_to = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $created_at_with_photos_from = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $created_at_with_photos_to = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value, \CasafariSDK\Enums\Api\V1\ListingAlerts\Feeds\ById\Get\Query\OrderByEnum|null|\SDKGenerator\Runtime\Omitted $order_by = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($alert_date_from !== \SDKGenerator\Runtime\Omitted::Value) { $this->alert_date_from = $alert_date_from; }
        if ($alert_date_to !== \SDKGenerator\Runtime\Omitted::Value) { $this->alert_date_to = $alert_date_to; }
        if ($alert_subtype !== \SDKGenerator\Runtime\Omitted::Value) { $this->alert_subtype = $alert_subtype; }
        if ($created_at_from !== \SDKGenerator\Runtime\Omitted::Value) { $this->created_at_from = $created_at_from; }
        if ($created_at_to !== \SDKGenerator\Runtime\Omitted::Value) { $this->created_at_to = $created_at_to; }
        if ($created_at_with_photos_from !== \SDKGenerator\Runtime\Omitted::Value) { $this->created_at_with_photos_from = $created_at_with_photos_from; }
        if ($created_at_with_photos_to !== \SDKGenerator\Runtime\Omitted::Value) { $this->created_at_with_photos_to = $created_at_with_photos_to; }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) { $this->limit = $limit; }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) { $this->offset = $offset; }
        if ($order_by !== \SDKGenerator\Runtime\Omitted::Value) { $this->order_by = $order_by; }
        $this->validateLevel('request');
    }
}
