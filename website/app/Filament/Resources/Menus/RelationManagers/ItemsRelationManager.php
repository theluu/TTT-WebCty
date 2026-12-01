<?php

namespace App\Filament\Resources\Menus\RelationManagers;

use App\Http\Middleware\HandleInertiaRequests;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\RelationManagers\Concerns\Translatable;

class ItemsRelationManager extends RelationManager
{
    use Translatable;

    protected static string $relationship = 'items';

    protected static ?string $title = 'Các mục menu';

    protected static ?string $modelLabel = 'mục menu';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('label')->label('Nhãn')->required()->maxLength(60),
            TextInput::make('route_name')->label('Trang nội bộ')
                ->helperText('Một trong: '.implode(', ', array_slice(HandleInertiaRequests::LINKABLE_ROUTES, 0, 7)).'. Có thể thêm #anchor, ví dụ services.index#staff-augmentation.')
                ->datalist(array_slice(HandleInertiaRequests::LINKABLE_ROUTES, 0, 7))
                ->requiredWithout('url'),
            TextInput::make('url')->label('Hoặc URL ngoài')->url()->requiredWithout('route_name'),
            Toggle::make('open_in_new_tab')->label('Mở tab mới'),
            Toggle::make('is_active')->label('Hiển thị')->default(true),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('label')
            ->columns([
                TextColumn::make('label')->label('Nhãn'),
                TextColumn::make('route_name')->label('Trang')->placeholder('—'),
                TextColumn::make('url')->label('URL')->placeholder('—'),
                ToggleColumn::make('is_active')->label('Hiển thị'),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->headerActions([LocaleSwitcher::make(), CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
