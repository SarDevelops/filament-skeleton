<?php

namespace App\Filament\Resources\SystemModules;

use App\Filament\Resources\SystemModules\ManageUserResource\Pages;
use App\Models\Role;
use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Actions\ActionGroup;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use pxlrbt\FilamentExcel\Actions\ExportBulkAction;
use Rawilk\FilamentPasswordInput\Password;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;

class ManageUserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\UnitEnum|null $navigationGroup = 'System Module';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                TextInput::make('first_name')
                    ->live()
                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('name', Str::slug($state)))->required(),
                TextInput::make('last_name')->required(),
                TextInput::make('email')->email()->required(),
                Select::make('role')
                    ->label('Select Role')
                    ->options(Role::all()->pluck('role_name', 'id'))
                    ->searchable()->required(),
                Password::make('password')
                    ->label('Password')
                    ->required()
                    ->inlineSuffix()
                    ->copyable(color: 'warning')
                    ->regeneratePassword(color: 'primary')->hiddenOn('edit'),
                // TextInput::make('confirm password')->label('Confirm Password')
                //     ->password()
                //     ->required()
                //     ->confirmed()->hiddenOn('edit'),
                TextInput::make('name')->required(),
                FileUpload::make('profile')->image()
                    ->visibility('public')
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('16:9')
                    ->imageResizeTargetWidth('1920')
                    ->imageResizeTargetHeight('1080')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        $role_name_closure = function (User $user) {
            return $user->roles->role_name;
        };
        return $table
            ->columns([
                ImageColumn::make('profile')->circular(),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('roles.role_name'),
            ])
            ->filters([

            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ])->icon('heroicon-m-ellipsis-horizontal'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ExportBulkAction::make(),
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
            'index' => Pages\ListManageUsers::route('/'),
            'create' => Pages\CreateManageUser::route('/create'),
            'view' => Pages\ViewManageUser::route('/{record}'),
            'edit' => Pages\EditManageUser::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return true;
    }
}
