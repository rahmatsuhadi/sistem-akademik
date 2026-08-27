<?php

namespace App\Enums;

enum AuditAction: string
{
    case CREATE = 'create';
    case UPDATE = 'update';
    case DELETE = 'delete';
    case BULK_CREATE = 'bulk_create';
    case BULK_UPDATE = 'bulk_update';

    public function label(): string
    {
        return match ($this) {
            self::CREATE => 'Tambah',
            self::UPDATE => 'Ubah',
            self::DELETE => 'Hapus',
            self::BULK_CREATE => 'Tambah Masal',
            self::BULK_UPDATE => 'Ubah Masal',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::CREATE => ' text-emerald-700 border-emerald-200',
            self::UPDATE => ' text-amber-700 border-amber-200',
            self::DELETE => ' text-rose-700 border-rose-200',
            self::BULK_CREATE => ' text-blue-700 border-blue-200',
            self::BULK_UPDATE => ' text-indigo-700 border-indigo-200',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::CREATE => 'heroicon-o-plus-circle',
            self::UPDATE => 'heroicon-o-pencil-square',
            self::DELETE => 'heroicon-o-trash',
            self::BULK_CREATE => 'heroicon-o-document-duplicate',
            self::BULK_UPDATE => 'heroicon-o-queue-list',
        };
    }

    public static function getBadgeInfo(?string $event): array
    {
        $action = $event ? self::tryFrom($event) : null;

        if ($action) {
            return [
                'label' => $action->label(),
                'class' => $action->badgeClass(),
                'icon'  => $action->icon(),
            ];
        }

        return [
            'label' => $event ? ucfirst($event) : 'Aktivitas',
            'class' => 'bg-slate-50 text-slate-700 border-slate-200',
            'icon'  => 'heroicon-o-clipboard-document-list',
        ];
    }
}
