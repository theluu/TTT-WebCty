<?php

namespace App\Filament\Resources\SeoMetadata;

use App\Filament\Resources\SeoMetadata\Pages\ListSeoMetadata;
use App\Filament\Resources\SeoMetadata\Pages\CreateSeoMetadata;
use App\Filament\Resources\SeoMetadata\Pages\EditSeoMetadata;
use App\Filament\Resources\SeoMetadata\Schemas\SeoMetadataForm;
use App\Filament\Resources\SeoMetadata\Tables\SeoMetadataTable;

use App\Models\SeoMetadata;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;
use UnitEnum;

class SeoMetadataResource extends Resource
{
    use Translatable;

    protected static ?string $model = SeoMetadata::class;

    protected static ?string $slug = 'seo';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected static string|UnitEnum|null $navigationGroup = 'Hệ thống';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'SEO';

    protected static ?string $pluralModelLabel = 'SEO';

    public static function form(Schema $schema): Schema
    {
        return SeoMetadataForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SeoMetadataTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSeoMetadata::route('/'),
            'create' => CreateSeoMetadata::route('/create'),
            'edit' => EditSeoMetadata::route('/{record}/edit'),
        ];
    }
}
