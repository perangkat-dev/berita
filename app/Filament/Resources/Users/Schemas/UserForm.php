<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
Use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use App\Enums\UserRole;


class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at'),
                TextInput::make('password')
                    ->password()
                    ->required(),
                Select::make('role')
                    ->label('Role Pengguna')
                    ->options(UserRole::class)
                    ->default(UserRole::User)
                    ->required()
                    ->native(false),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
