<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Storage;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $title = 'Site Settings';
    protected static ?int $navigationSort = 100;

    protected static string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::first();
        if ($settings) {
            $this->form->fill($settings->toArray());
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Site Identity')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('site_name')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(3),
                                FileUpload::make('site_logo')
                                    ->label('Site Logo')
                                    ->image()
                                    ->directory('settings')
                                    ->disk('public')
                                    ->imagePreviewHeight('50')
                                    ->maxSize(2048)
                                    ->downloadable()
                                    ->openable()
                                    ->columnSpan(1),
                                FileUpload::make('site_favicon')
                                    ->label('Site Favicon')
                                    ->image()
                                    ->directory('settings')
                                    ->disk('public')
                                    ->imagePreviewHeight('50')
                                    ->maxSize(1024)
                                    ->downloadable()
                                    ->openable()
                                    ->columnSpan(1),
                            ]),
                    ]),

                Section::make('Contact Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('contact_email')
                                    ->email()
                                    ->maxLength(255),
                                TextInput::make('contact_phone')
                                    ->tel()
                                    ->maxLength(255),
                                Textarea::make('address')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Social Media')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('facebook_url')
                                    ->label('Facebook URL')
                                    ->url()
                                    ->maxLength(255)
                                    ->placeholder('https://facebook.com/yourpage'),
                                TextInput::make('instagram_url')
                                    ->label('Instagram URL')
                                    ->url()
                                    ->maxLength(255)
                                    ->placeholder('https://instagram.com/yourprofile'),
                                TextInput::make('youtube_url')
                                    ->label('YouTube URL')
                                    ->url()
                                    ->maxLength(255)
                                    ->placeholder('https://youtube.com/yourchannel')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Configuration')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('currency_symbol')
                                    ->required()
                                    ->maxLength(10)
                                    ->default('$'),
                                TextInput::make('currency_code')
                                    ->required()
                                    ->maxLength(10)
                                    ->default('USD'),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $settings = Setting::first();

        if ($settings) {
            $settings->update($data);
        } else {
            Setting::create($data);
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
