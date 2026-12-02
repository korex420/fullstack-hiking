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
}