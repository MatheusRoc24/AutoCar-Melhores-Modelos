<?php

namespace App\Controllers;

use App\Models\VeiculosModel;

class Home extends BaseController
{
    public function index()
    {
        $veiculos = (new VeiculosModel())
            ->select(
                "veiculos.*, modelos.nome AS modelo_nome, marcas.nome AS marca_nome",
            )
            ->join("modelos", "modelos.id = veiculos.modelo_id")
            ->join("marcas", "marcas.id = modelos.marca_id")
            ->orderBy("veiculos.id", "DESC")
            ->findAll();

        return view("Home", [
            "title" => "AutoCar | Catálogo de veículos",
            "veiculos" => $veiculos,
        ]);
    }
}
