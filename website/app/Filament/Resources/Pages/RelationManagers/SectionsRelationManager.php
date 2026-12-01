<?php

namespace App\Filament\Resources\Pages\RelationManagers;

use App\Sections\SectionRegistry;
use App\Sections\SectionType;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\RelationManagers\Concerns\Translatable;

/**
 * Fixed-schema sections: the form shown depends on the section type (App\Sections\Types).
 * No drag-and-drop builder — admins edit content, order and visibility.
 */
class SectionsRelationManager extends RelationManager
{
    use Translatable;

    protected static string $relationship = 'sections';

    protected static ?string $title = 'Các section';

    protected static ?string $modelLabel = 'section';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')->label('Loại section')->options(SectionRegistry::options())
                ->required()->live()->disabledOn('edit')->native(false),
            TextInput::make('sort_order')->label('Thứ tự')->numeric()->default(fn () => ($this->getOwnerRecord()->sections()->max('sort_order') ?? 0) + 1),
            Toggle::make('is_active')->label('Hiển thị')->default(true),
            Group::make()
                ->statePath('data')
                ->schema(fn (Get $get): array => SectionRegistry::has((string) $get('type')) ? SectionRegistry::get($get('type'))->components() : [])
                ->columnSpanFull(),
        ])->columns(3);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitle(fn ($record) => SectionRegistry::has($record->type) ? SectionRegistry::get($record->type)->label() : $record->type)
            ->columns([
                TextColumn::make('sort_order')->label('#'),
                TextColumn::make('type')->label('Loại')->formatStateUsing(fn (string $state) => SectionRegistry::has($state) ? SectionRegistry::get($state)->label() : $state),
                TextColumn::make('heading')->label('Tiêu đề')->state(fn ($record) => ($d = $record->getTranslation('data', $this->activeLocale ?? 'en')) ? ($d['heading'] ?? $d['title'] ?? '—') : '—')->limit(60),
                ToggleColumn::make('is_active')->label('Hiển thị'),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->headerActions([LocaleSwitcher::make(), CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
