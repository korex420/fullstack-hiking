<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TrailSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('trails')->insertBatch([
            ['name' => 'Sample Canal Walk', 'location' => 'Wolverhampton', 'description' => 'Flat towpath walk.', 'difficulty' => 'easy', 'length_km' => 4.5, 'duration_minutes' => 70, 'latitude' => 52.5870, 'longitude' => -2.1288],
            ['name' => 'Sample Hill Loop', 'location' => 'Cannock', 'description' => 'Woodland loop with climbs.', 'difficulty' => 'moderate', 'length_km' => 8.0, 'duration_minutes' => 150, 'latitude' => 52.7300, 'longitude' => -2.0100],
        ]);
    }
}