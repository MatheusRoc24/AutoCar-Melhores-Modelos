<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVehicleImage extends Migration
{
    public function up()
    {
        if (!$this->db->fieldExists("imagem", "veiculos")) {
            $this->forge->addColumn("veiculos", [
                "imagem" => [
                    "type" => "VARCHAR",
                    "constraint" => 255,
                    "null" => true,
                    "after" => "ano",
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists("imagem", "veiculos")) {
            $this->forge->dropColumn("veiculos", "imagem");
        }
    }
}
