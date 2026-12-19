<?php

namespace App\Filament\Resources\Template;

use Filament\Forms;
use Filament\Tables;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use App\Models\EmailTemplate;
use Filament\Resources\Resource;
use Illuminate\Support\HtmlString;
use App\Models\Template\HeaderTemplate;
use Filament\Forms\Components\KeyValue;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\Template\HeaderTemplateResource\Pages;
use App\Filament\Resources\Template\HeaderTemplateResource\RelationManagers;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;

class HeaderTemplateResource extends Resource
{
    protected static ?string $model = EmailTemplate::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Templates';

    protected static ?string $navigationLabel = 'Header Template';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-square-3-stack-3d';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('slug','email-header');
    }
    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            //     TextInput::make('name')
            //     ->helperText(new HtmlString('Enter template <strong> Title</strong>'))
            //     ->placeholder('Enter mail Title')->rules('required')
            //     ->live()
            //     ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
            //     ->live()
            //     ->required(),

            // TextInput::make('slug')
            //     ->required()->readonly(),

            // TextInput::make('subject')
            //     ->helperText(new HtmlString('Enter mail Subject <strong>Subject</strong>'))
            //     ->placeholder('Enter mail Subject'),

            KeyValue::make('placeholders')
                ->addActionLabel('Add Placeholder Name')
                ->keyLabel('refer_name')
                ->keyPlaceholder('{placeholder slug}')
                ->valueLabel('name')
                ->valuePlaceholder('placeholder name')
                ->rules('required')->required(),

            RichEditor::make('message')->rules('required')->required()
                ->toolbarButtons([
                    'attachFiles',
                    'blockquote',
                    'bold',
                    'bulletList',
                    'codeBlock',
                    'h2',
                    'h3',
                    'italic',
                    'link',
                    'orderedList',
                    'redo',
                    'strike',
                    'underline',
                    'undo',
                ]),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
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
            'index' => Pages\ListHeaderTemplates::route('/'),
            'create' => Pages\CreateHeaderTemplate::route('/create'),
            'view' => Pages\ViewHeaderTemplate::route('/{record}'),
            'edit' => Pages\EditHeaderTemplate::route('/{record}/edit'),
        ];
    }
    public static function canCreate(): bool
    {
       return false;
    }
}
