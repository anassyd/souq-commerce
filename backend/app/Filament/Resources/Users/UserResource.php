<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $modelLabel = 'عميل';

    protected static ?string $pluralModelLabel = 'العملاء';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columnSpanFull()->columns(2)->schema([
                TextInput::make('name')->label('الاسم')->required()->maxLength(100),
                TextInput::make('email')->label('الإيميل')->email()->required()->unique(ignoreRecord: true),
                TextInput::make('phone')->label('الموبايل')->tel(),
                Select::make('role')->label('الصلاحية')->options(['customer' => 'عميل', 'admin' => 'مدير'])->required()->default('customer')
                    ->helperText('المدير يقدر يدخل لوحة التحكم.'),
                TextInput::make('password')->label('كلمة السر')->password()->revealable()
                    ->required(fn (string $operation) => $operation === 'create')
                    ->dehydrated(fn ($state) => filled($state))
                    ->minLength(8)
                    ->helperText('سيبها فاضية لو مش عايز تغيّرها.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->withCount('orders'))
            ->columns([
                TextColumn::make('name')->label('الاسم')->searchable(),
                TextColumn::make('email')->label('الإيميل')->searchable(),
                TextColumn::make('phone')->label('الموبايل')->placeholder('—'),
                TextColumn::make('orders_count')->label('الطلبات')->badge(),
                TextColumn::make('role')->label('الصلاحية')->badge()
                    ->formatStateUsing(fn ($state) => $state === 'admin' ? 'مدير' : 'عميل')
                    ->color(fn ($state) => $state === 'admin' ? 'warning' : 'gray'),
                TextColumn::make('created_at')->label('تاريخ التسجيل')->date('j M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')->label('الصلاحية')->options(['customer' => 'عميل', 'admin' => 'مدير']),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
