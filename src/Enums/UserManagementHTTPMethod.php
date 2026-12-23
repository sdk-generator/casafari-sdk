<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum UserManagementHTTPMethod: string
{
    case DELETE = 'DELETE';
    case GET = 'GET';
    case HEAD = 'HEAD';
    case OPTIONS = 'OPTIONS';
    case PATCH = 'PATCH';
    case POST = 'POST';
    case PUT = 'PUT';
}
