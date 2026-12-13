<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dashboard;

class DashboardsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Never truncate live dashboard content. Only create a row if none exists.
        if (Dashboard::query()->exists()) {
            return;
        }

        Dashboard::create([
            'site_name' => 'ITconcerns',
        ]);
    }
}
