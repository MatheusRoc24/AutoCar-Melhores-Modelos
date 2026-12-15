<?php

namespace App\Models;

use CodeIgniter\Model;

class VeiculosModel extends Model
{
    protected $table = "veiculos";
    protected $primaryKey = "id";
    protected $allowedFields = ["modelo_id", "preco", "ano", "imagem"];
}
