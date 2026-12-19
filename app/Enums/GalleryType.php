<?php

declare(strict_types=1);

namespace App\Enums;

enum GalleryType: string
{
    case Photos = 'photos';
    case Videos = 'videos';
}
