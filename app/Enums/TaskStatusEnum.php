<?php

namespace App\Enums;

enum TaskStatusEnum: int
{
    /** Ожидает выполнения */
    case WAITING = 1;
    /** Выполняется */
    case ACTIVE = 2;
    /** Выполнена */
    case READY = 3;
}
