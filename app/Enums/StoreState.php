<?php

namespace App\Enums;

enum StoreState: string
{
    case Open = 'open';
    case Closed = 'closed';
    case TemporarilyClosed = 'temporarily_closed';
}
