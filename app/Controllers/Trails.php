<?php

namespace App\Controllers;

use App\Models\TrailModel;

class Trails extends BaseController
{
    public function index()
    {
        $model = new TrailModel();

        return view('trails/index', ['trails' => $model->findAll()]);
    }
     public function show(int $id)
    {
        $trail = (new TrailModel())->find($id);

        if ($trail === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('trails/show', ['trail' => $trail]);
    }
        public function search()
    {
        $term  = trim((string) $this->request->getGet('q'));
        $model = new TrailModel();

        if ($term !== '') {
            $model->groupStart()
                ->like('name', $term)
                ->orLike('location', $term)
                ->orLike('difficulty', $term)
                ->groupEnd();
        }

        return $this->response->setJSON(array_map('intval', array_column($model->findAll(), 'id')));
    }
}