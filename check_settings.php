<?php
use App\Models\Setting;

$setting = Setting::first();
if ($setting) {
    echo "Site Name: " . $setting->site_name . "\n";
    echo "Logo Path: " . $setting->site_logo . "\n";
    echo "Favicon Path: " . $setting->site_favicon . "\n";
} else {
    echo "No settings found.\n";
}
