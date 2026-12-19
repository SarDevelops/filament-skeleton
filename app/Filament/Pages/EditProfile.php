<?php

namespace App\Filament\Pages;

use Filament\Forms;
use App\Models\Role;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Pages\Page;
use Illuminate\Support\Str;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Support\Exceptions\Halt;

class EditProfile extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    public ?array $data = [];

    public $record;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'filament.pages.edit-profile';

    public function mount(): void
    {
        $this->form->fill(auth()->user()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
                
                Section::make()
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        Section::make()
                            ->columns([
                                'sm' => 2,
                            ])
                            ->schema([

                                TextInput::make('first_name')
                                    ->live()
                                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('name', Str::slug($state)))->required(),
                                TextInput::make('last_name'),
                                TextInput::make('email')->email()->required(),
                                Select::make('role')
                                    ->label('Select Role')
                                    ->options(Role::all()->pluck('role_name', 'id'))
                                    ->searchable()->required()
                                    // Users must not be able to change their own role.
                                    ->disabled()->dehydrated(false),
                                TextInput::make('name')->required(),
                            ]),
                        FileUpload::make('profile')->image()
                    ->visibility('public')
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('16:9')
                            ->imageResizeTargetWidth('1920')
                            ->imageResizeTargetHeight('1080')->required(),
                    ]),
                // Section::make()
                //     ->columnSpan(2)
                //     ->columns(2)
                //     ->schema([
                //         Section::make('Reset Password')
                //             ->schema([
                //                 TextInput::make('password')
                //                     ->password()
                //                     ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                //                     ->confirmed(),
                //                 TextInput::make('password_confirmation')

                //             ]),

                //     ]),

            ])
            ->statePath('data');

    }

    // public function edit(): void
    // {
    //     $data = $this->form->getState();

    //     $this->record->update($data);
    // }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(__('Save Change'))
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();
            auth()->user()->update($data);
        } catch (Halt $exception) {
            return;
        }
        Notification::make()
            ->success()
            ->title(__('Profile Update success fully'))
            ->send();
    }

}
