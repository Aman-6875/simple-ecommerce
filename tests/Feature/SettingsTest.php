<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Filament\Pages\ManageSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;



    public function test_settings_can_be_updated()
    {
        $user = User::factory()->create();
        Setting::create([
            'site_name' => 'Old Name',
            'currency_symbol' => '$',
            'currency_code' => 'USD',
        ]);

        Livewire::actingAs($user)
            ->test(ManageSettings::class)
            ->fillForm([
                'site_name' => 'New Name',
                'currency_symbol' => '€',
                'currency_code' => 'EUR',
            ])
            ->call('save')
            ->assertNotified('Settings saved successfully');

        $this->assertDatabaseHas('settings', [
            'site_name' => 'New Name',
            'currency_symbol' => '€',
            'currency_code' => 'EUR',
        ]);
    }

    public function test_site_logo_can_be_uploaded()
    {
        Storage::fake('public');

        $user = User::factory()->create();
        Setting::create([
            'site_name' => 'My Shop',
        ]);

        $file = UploadedFile::fake()->image('logo.png');

        Livewire::actingAs($user)
            ->test(ManageSettings::class)
            ->fillForm([
                'site_logo' => $file,
            ])
            ->call('save')
            ->assertNotified('Settings saved successfully');

        $setting = Setting::first();
        $this->assertNotNull($setting->site_logo);
        Storage::disk('public')->assertExists($setting->site_logo);
    }
}
