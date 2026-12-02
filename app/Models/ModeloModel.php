<?php

namespace App\Models;

use CodeIgniter\Model;

class ModeloModel extends Model
{
protected $table = 'modelo';

protected  $allowedFields = ['marca_id', 'nome'];

}