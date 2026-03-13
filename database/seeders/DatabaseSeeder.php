<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Item::create(['name' => 'First Item', 'description' => 'Hello from the database!']);
        Item::create(['name' => 'Second Item', 'description' => 'SQLite is working.']);
        Item::create(['name' => 'Third Item', 'description' => 'Orchestration complete.']);
    }
}
