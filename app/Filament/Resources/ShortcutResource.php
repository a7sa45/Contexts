<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShortcutResource\Pages;
use App\Filament\Resources\ShortcutResource\RelationManagers;
use App\Filament\Roles;
use Filament\Resources\Forms\Components;
use Filament\Resources\Forms\Form;
use Filament\Resources\Resource;
use Filament\Resources\Tables\Columns;
use Filament\Resources\Tables\Filter;
use Filament\Resources\Tables\Table;

class ShortcutResource extends Resource
{
    public static $icon = 'heroicon-o-collection';

    public static function form(Form $form)
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table)
    {
        return $table
            ->columns([
                Columns\Text::make('title'),
                Columns\Text::make('url'),
                Columns\Text::make('body'),
                Columns\Text::make('icon'),
                Columns\Text::make('color'),
                Columns\Text::make('user.name'),
            ])
            ->filters([
                //
            ]);
    }

    public static function relations()
    {
        return [
            //
        ];
    }

    public static function routes()
    {
        return [
            Pages\ListShortcuts::routeTo('/', 'index'),
            Pages\CreateShortcut::routeTo('/create', 'create'),
            Pages\EditShortcut::routeTo('/{record}/edit', 'edit'),
        ];
    }
}
