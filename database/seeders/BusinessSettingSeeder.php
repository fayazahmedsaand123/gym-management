<?php

namespace Database\Seeders;

use App\Models\BusinessSetting;
use Illuminate\Database\Seeder;

class BusinessSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['gym_name', 'GYMCORE Fitness', 'string', 'branding'],
            ['gym_email', 'hello@gymcore.test', 'string', 'general'],
            ['gym_phone', '0300 1234567', 'string', 'general'],
            ['gym_address', '12-C Fitness Avenue, Gulberg, Lahore', 'string', 'general'],
            ['gym_about', 'A premium strength, conditioning and wellness studio built for every fitness level.', 'string', 'general'],
            ['gym_logo', null, 'string', 'branding'],
            ['currency_code', 'PKR', 'string', 'financial'],
            ['currency_symbol', 'Rs', 'string', 'financial'],
            ['tax_percentage', 0, 'number', 'financial'],
            ['invoice_prefix', 'INV', 'string', 'financial'],
            ['opening_time', '06:00', 'string', 'operations'],
            ['closing_time', '23:00', 'string', 'operations'],
            ['facebook_url', 'https://facebook.com/gymcorefitness', 'string', 'social'],
            ['instagram_url', 'https://instagram.com/gymcorefitness', 'string', 'social'],
        ];

        foreach ($settings as [$key, $value, $type, $group]) {
            BusinessSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => $type, 'group' => $group]
            );
        }
    }
}
