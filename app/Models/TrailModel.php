<?php

namespace App\Models;

use CodeIgniter\Model;

class TrailModel extends Model
{
    protected $table         = 'trails';
    protected $allowedFields = ['name', 'location', 'description', 'difficulty', 'length_km', 'duration_minutes', 'latitude', 'longitude', 'image'];
    protected $useTimestamps = true;
}