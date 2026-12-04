<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table         = 'reviews';
    protected $allowedFields = ['trail_id', 'user_id', 'rating', 'comment', 'photo'];
    protected $useTimestamps = true;

    public function forTrail(int $trailId): array
    {
        return $this->select('reviews.rating, reviews.comment, reviews.photo, reviews.created_at, users.name')
            ->join('users', 'users.id = reviews.user_id')
            ->where('trail_id', $trailId)
            ->orderBy('reviews.id', 'DESC')
            ->findAll();
    }
}