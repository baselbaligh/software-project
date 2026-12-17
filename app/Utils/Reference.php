<?php
declare(strict_types=1);

namespace App\Utils;

class Reference
{
    public static function generate(): string
    {
        return 'CR-' . random_int(100000, 999999);
    }
}
