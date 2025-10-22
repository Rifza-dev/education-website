<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        School::insert([
            [
                'name'  => 'Sunrise Public School',
                'email' => 'sunrise@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'  => 'Bright Future Academy',
                'email' => 'brightfuture@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'  => 'Green Valley School',
                'email' => 'greenvalley@example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
