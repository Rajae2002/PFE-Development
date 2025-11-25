<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSettings;

class SystemSettingsOnly extends Seeder
{
    public function run(): void
    {
        // Create default system settings if not exists
        if (!SystemSettings::find(1)) {
            SystemSettings::create([
                'id' => 1,
                'title' => 'Mode de maintenance',
                'description' => 'main flag for maintenance mode',
                'enabled' => false,
                'start_at' => null,
                'end_at' => null,
            ]);
        }
    }
}
