<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Rawilk\FilamentPasswordInput\Password;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Components\Grid;
use Filament\Support\Exceptions\Halt;

class ChangePassword extends Page implements HasSchemas
{

    use InteractsWithSchemas;

    public ?array $data = [];

    public $record;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'filament.pages.change-password';

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
                Grid::make(1)
                ->columns(1)
                ->columnSpan(1)
                    ->schema([
                        Section::make()
                            ->schema([
                                Password::make('password')
                                    ->label('New Password')
                                    ->required()
                                    ->regeneratePassword(),
                            ])->columns(2),
                            // PasswordAction::make('secure_action')->action('enableTwoFactor')->icon('heroicon-s-shield-check')

                    // Forms\Components\TextInput::make("current_password")
                    //     ->required()
                    //     ->password()
                    //     ->rule("current_password"),
                    ]),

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
            ->title(__('Password Update successfully'))
            ->send();
    }

}
