<?php

namespace App\Filament\Resources\SystemModules;

use Closure;
use Filament\Forms;
use App\Models\Role;
use Filament\Tables;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use App\Models\SystemModules\ManageRole;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Actions\ActionGroup;
use Filament\Tables\Columns\ToggleColumn;
use App\Filament\Resources\SystemModules\ManageRoleResource\Pages;
use Filament\Schemas\Components\Grid;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;

class ManageRoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static string|\UnitEnum|null $navigationGroup = 'System Module';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                Grid::make(3)
                    ->schema([
                        Section::make()
                            ->columnSpan(2)
                            ->columns(2)
                            ->schema([
                                TextInput::make('role_name')
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set, ?string $state) =>
                                        $set('role_type', Str::slug($state))
                                    ),
                                TextInput::make('role_type'),
                                // TextInput::make('updated_at'),
                            ]),

                        Grid::make(1)
                                ->columns(1)
                                ->columnSpan(1)
                                ->schema([
                                    // Section::make()
                                    //     ->columnSpan(1)
                                    //     ->columns(1)
                                    //     ->schema([
                                    //         TextInput::make('created_at')
                                    //             ->columnSpan('full'),
                                    //     ]),
                                ]),
                        ]),

            ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('role_name')
                    ->searchable()
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->updateStateUsing(function (Model $record, $state) {
                        $record->update([
                            'is_active' => (string)((int) $state),
                        ]);
                        Notification::make()
                            ->title('Updated successfully')
                            ->success()
                            ->send();
                    })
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
            'index' => Pages\ListManageRoles::route('/'),
            'create' => Pages\CreateManageRole::route('/create'),
            'view' => Pages\ViewManageRole::route('/{record}'),
            'edit' => Pages\EditManageRole::route('/{record}/edit'),
        ];
    }
}
