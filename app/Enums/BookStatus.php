<?php

declare(strict_types=1);

namespace App\Enums;

enum BookStatus: int
{
    case PUBLISHED = 1;
    case IN_REVIEW = 2;
    case DRAFT = 3;
}
