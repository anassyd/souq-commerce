<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->columnSpanFull()->schema([
                TextInput::make('name')->label('اسم القسم')->required()->maxLength(255),
                TextInput::make('slug')->label('الرابط (بالإنجليزي)')->required()->unique(ignoreRecord: true)
                    ->alphaDash()->maxLength(255)->helperText('مثال: perfumes'),
                TextInput::make('sort')->label('الترتيب في القائمة')->numeric()->default(0),
                Toggle::make('is_active')->label('ظاهر في المتجر')->default(true)->inline(false),
                FileUpload::make('image')->label('صورة القسم')->image()->disk('public')->directory('categories')->columnSpanFull(),
            ]),
        ]);
    }
}
