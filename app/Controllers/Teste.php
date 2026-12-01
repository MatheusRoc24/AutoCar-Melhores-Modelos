<?php

namespace App\Controllers;

use Config\Database;

class Teste extends BaseController
{
    public function index()
    {
        try {
            $db = Database::connect();

            $db->query('SELECT 1');

            return 'Conexão com o banco funcionando!';
        } catch (\Throwable $e) {
            return '<pre>' . $e->getMessage() . "\n\n" . $e->getTraceAsString() . '</pre>';
        }
    }
}