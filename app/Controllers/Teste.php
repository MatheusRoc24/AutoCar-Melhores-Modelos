<?php

namespace App\Controllers;

use App\Models\MarcaModel;
use App\Models\ModeloModel;
use App\Models\UsuariosModel;
use App\Models\VeiculosModel;
class Teste extends BaseController
{
    public function index()
    {
        $MarcaModel = new MarcaModel();
        $ModeloModel = new ModeloModel();
        $UsuariosModel = new UsuariosModel();
        $VeiculosModel = new VeiculosModel();

        $marcas = $MarcaModel->findAll();
        $modelos = $ModeloModel->findAll();
        $Usuarios = $UsuariosModel->findAll();
        $Veiculos = $VeiculosModel->findAll();
        return print_r([$Veiculos, $marcas, $modelos, $Usuarios]);
    }
}
