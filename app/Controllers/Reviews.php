<?php

namespace App\Controllers;

use App\Models\ReviewModel;
use App\Models\TrailModel;

class Reviews extends BaseController
{
    public function index(int $trailId)
    {
        return $this->response->setJSON((new ReviewModel())->forTrail($trailId));
    }

    public function store(int $trailId)
    {
        if (! session('user_id')) {
            return $this->reply(401, ['Please log in to leave a review.']);
        }

        if ((new TrailModel())->find($trailId) === null) {
            return $this->reply(404, ['Trail not found.']);
        }

        $rules = [
            'rating'  => 'required|in_list[1,2,3,4,5]',
            'comment' => 'required|max_length[1000]',
        ];

        $photo    = $this->request->getFile('photo');
        $hasPhoto = $photo !== null && $photo->getError() !== UPLOAD_ERR_NO_FILE;

        if ($hasPhoto) {
            $rules['photo'] = 'uploaded[photo]|is_image[photo]|mime_in[photo,image/jpeg,image/png,image/webp]|max_size[photo,2048]';
        }

        if (! $this->validate($rules)) {
            return $this->reply(422, array_values($this->validator->getErrors()));
        }

        $fileName = null;

        if ($hasPhoto) {
            $fileName = $photo->getRandomName();
            $photo->move(FCPATH . 'uploads', $fileName);
        }

        (new ReviewModel())->insert([
            'trail_id' => $trailId,
            'user_id'  => session('user_id'),
            'rating'   => $this->request->getPost('rating'),
            'comment'  => $this->request->getPost('comment'),
            'photo'    => $fileName,
        ]);

        return $this->reply(201);
    }

    // Every reply carries a fresh CSRF token for the next form post
    private function reply(int $status, array $errors = [])
    {
        return $this->response->setStatusCode($status)->setJSON(['errors' => $errors, 'csrf' => csrf_hash()]);
    }
}