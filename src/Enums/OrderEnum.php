<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

/**
 * Used by:
 * - Api.V1.Properties.Search.Post.Query.Order
 * - Api.V2.Properties.Search.Post.Query.Order
 */
enum OrderEnum: string
{
    case Asc = 'asc';
    case Desc = 'desc';
}
