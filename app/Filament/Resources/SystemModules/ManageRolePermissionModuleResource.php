<?php

namespace App\Filament\Resources\SystemModules;

use Filament\Forms;
use Filament\Tables;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use App\Models\RolePermissionModule;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Actions\ActionGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\SystemModules\ManageRolePermissionModuleResource\Pages;
use App\Filament\Resources\SystemModules\ManageRolePermissionModuleResource\RelationManagers;
use Filament\Schemas\Components\Grid;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;

class ManageRolePermissionModuleResource extends Resource
{
    protected static ?string $model = RolePermissionModule::class;

    protected static string|\UnitEnum|null $navigationGroup = 'System Module';

    protected static ?string $navigationLabel = 'Modules';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-wallet';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                Grid::make(1)
                ->columns(1)
                
                ->schema([
                    TextInput::make('module_name')
                        ->label('Module Name')                        ->live()
                        ->afterStateUpdated(fn(Set $set, ?string $state) => $set('module_type', Str::slug($state)))->required(),
                    TextInput::make('module_type')
                    ->label('Module Type')
                    ->required()->readonly(),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('module_name')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                ViewAction::make(),
                EditAction::make(),
                ])->icon('heroicon-m-ellipsis-horizontal')
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListManageRolePermissionModules::route('/'),
            'create' => Pages\CreateManageRolePermissionModule::route('/create'),
            'view' => Pages\ViewManageRolePermissionModule::route('/{record}'),
            'edit' => Pages\EditManageRolePermissionModule::route('/{record}/edit'),
        ];
    }
}
