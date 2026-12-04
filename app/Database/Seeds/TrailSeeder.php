<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TrailSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('trails')->insertBatch([
            [
                'name' => 'Baggeridge Circular Walk', 'location' => 'Baggeridge Country Park, near Wolverhampton',
                'description' => 'A short loop through the woods and meadows of a former colliery site. Can be muddy in places.',
                'difficulty' => 'easy', 'length_km' => 2.4, 'duration_minutes' => 40,
                'latitude' => 52.5385, 'longitude' => -2.1480,
            ],
            [
                'name' => 'Smestow Valley Railway Walk', 'location' => 'Wolverhampton',
                'description' => 'A gentle walk along an old railway line beside Smestow Brook and the local nature reserve.',
                'difficulty' => 'easy', 'length_km' => 1.6, 'duration_minutes' => 25,
                'latitude' => 52.5905, 'longitude' => -2.1520,
            ],
            [
                'name' => 'Sutton Park 5km Route', 'location' => 'Sutton Coldfield, Birmingham',
                'description' => 'A circular route through a large historic park, with car parks at its starting points.',
                'difficulty' => 'easy', 'length_km' => 5.0, 'duration_minutes' => 75,
                'latitude' => 52.5630, 'longitude' => -1.8400,
            ],
            [
                'name' => 'Lickey Hills Circular Walk', 'location' => 'Rednal, Birmingham',
                'description' => 'Woodland paths and a climb up Beacon Hill with wide views over the countryside.',
                'difficulty' => 'moderate', 'length_km' => 5.5, 'duration_minutes' => 90,
                'latitude' => 52.3766, 'longitude' => -2.0102,
            ],
            [
                'name' => 'Coombe Lakeside Walk', 'location' => 'Coombe Country Park, Coventry',
                'description' => 'A loop from the visitor centre that crosses the bridge and follows the bank of Coombe Pool.',
                'difficulty' => 'easy', 'length_km' => 3.2, 'duration_minutes' => 50,
                'latitude' => 52.4120, 'longitude' => -1.4091,
            ],
        ]);
    }
}