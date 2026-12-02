<?php

namespace App\Controllers;

use App\Models\MarcaModel;

class Teste extends BaseController
{
    public function index()
    {
        $MarcaModel = new MarcaModel();

        $marcas = $MarcaModel->findAll();

        return print_r($marcas);
    }
}