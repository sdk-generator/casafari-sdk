<?php
declare(strict_types=1);

namespace CasafariSDK\Enums\Api\V1\Properties\Search\Post;

enum QueryOrder: string
{
    case Asc = 'asc';
    case Desc = 'desc';
}
