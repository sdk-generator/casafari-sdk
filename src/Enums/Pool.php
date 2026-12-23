<?php
declare(strict_types=1);

namespace CasafariSDK\Enums;

enum Pool: string
{
    case NewDevelopment = 'new_development';
    case SameProject = 'same_project';
}
