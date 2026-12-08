<?php

namespace Database\Seeders {

    use App\Models\Setting;
    use Illuminate\Database\Seeder;

    class SettingsSeeder extends Seeder
    {
        public function run(): void
        {
            Setting::create([
                'title'                 => config('app.name'),
                'description'           => config('app.description'),
                'version'               => config('app.version'),
                'items_per_page'        => config('app.default_pagination'),
                'enable_passkeys'       => config('auth.settings.enable_passkeys'),
                'enable_reset_password' => config('auth.settings.enable_reset_password'),
                'enable_otp_support'    => config('auth.settings.enable_otp'),
                'enable_registration'   => config('auth.settings.enable_registration'),
            ]);
        }
    }
}
