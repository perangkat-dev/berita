<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasLabel, HasColor
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Journalist = 'journalist';
    case User = 'user';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Editor => 'Editor / Redaktur',
            self::Journalist => 'Jurnalis / Penulis',
            self::User => 'Pembaca (User)',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Admin => 'danger',
            self::Editor => 'warning',
            self::Journalist => 'info',
            self::User => 'gray',
        };
    }

    public function canAccessAdminPanel(): bool
    {
        return in_array($this, [
            self::Admin,
            self::Editor,
            self::Journalist,
        ]);
    }
}
