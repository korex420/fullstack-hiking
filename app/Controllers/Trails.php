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
}