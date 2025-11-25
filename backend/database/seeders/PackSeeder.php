<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{

    DB::statement('SET FOREIGN_KEY_CHECKS=0;'); // Disable FK checks
    DB::table('packs')->truncate();
    DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // Re-enable FK checks

    \App\Models\Pack::create([
        'titre' => 'Standard',
        'description' => 'recitation en-ligne',
        'prix' => 99.99,
        'mode' => 'en ligne',
    ]);

    \App\Models\Pack::create([
        'titre' => 'Gold',
        'description' => "recitation en-ligne \nacces au cours en-ligne",
        'prix' => 249.99,
        'mode' => 'en ligne',
    ]);
    \App\Models\Pack::create([
        'titre' => 'VIP',
        'description' => "recitation en-ligne \nacces au cours en-ligne \ndes cours presntial",
        'prix' => 399.99,
        'mode' => 'Hybrid',
    ]);
}
}
