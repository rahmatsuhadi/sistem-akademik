<?php

namespace App\Enums;

enum AuditAction: string
{
    case CREATE = 'create';
    case UPDATE = 'update';
    case DELETE = 'delete';
    case BULK_CREATE = 'bulk_create';
    case BULK_UPDATE = 'bulk_update';
}
