<?php
declare(strict_types=1);

namespace App\Config;

final class Constants
{
    public const OPEN_HOUR = 8;
    public const LAST_START_HOUR = 21;
    public const CLOSE_HOUR = 22;
    public const MAX_HOURS = 4;

    public const SPORTS = ['Football', 'Padel', 'Tennis', 'Basketball'];
    public const ROLES = ['customer', 'owner'];
    public const PAYMENT_METHODS = ['Card', 'Pay at venue'];
}
