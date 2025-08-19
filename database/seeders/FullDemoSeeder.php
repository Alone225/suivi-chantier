<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FullDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $project = \App\Models\Project::factory()->create();
        $client  = \App\Models\Client::factory()->for($project)->create();
        \App\Models\PaymentSchedule::factory(5)->for($project)->for($client)->create();
        \App\Models\Expense::factory(10)->for($project)->create();
    }
}
