<?php

namespace App\Models;

use CodeIgniter\Model;

class ModeloModel extends Model
{
    protected $table = "modelos";

    protected $allowedFields = ["marca_id", "nome"];
}
