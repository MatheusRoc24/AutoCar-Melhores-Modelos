<?php
namespace App\Controllers;

use App\Models\MarcaModel;
use App\Models\ModeloModel;
use App\Models\VeiculosModel;

class Modelos extends BaseController
{
    public function index()
    {
        $model = new ModeloModel();
        $editing = $this->request->getGet("edit");
        return view("admin/modelos", [
            "title" => "Modelos",
            "modelos" => $model
                ->select("modelos.*, marcas.nome AS marca_nome")
                ->join("marcas", "marcas.id = modelos.marca_id")
                ->findAll(),
            "marcas" => (new MarcaModel())->findAll(),
            "editing" => $editing ? $model->find((int) $editing) : null,
        ]);
    }
    public function salvar()
    {
        $rules = [
            "nome" => "required|min_length[2]|max_length[120]",
            "marca_id" => "required|is_natural_no_zero",
        ];
        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with("errors", $this->validator->getErrors());
        }
        $marcaId = (int) $this->request->getPost("marca_id");
        if (!(new MarcaModel())->find($marcaId)) {
            return redirect()
                ->back()
                ->withInput()
                ->with("error", "Selecione uma marca cadastrada.");
        }

        $model = new ModeloModel();
        $id = $this->request->getPost("id");
        $data = [
            "nome" => trim($this->request->getPost("nome")),
            "marca_id" => $marcaId,
        ];
        $id ? $model->update((int) $id, $data) : $model->insert($data);
        return redirect()
            ->to(site_url("admin/modelos"))
            ->with("message", "Modelo salvo.");
    }
    public function excluir($id)
    {
        $dependentes = (new VeiculosModel())
            ->where("modelo_id", (int) $id)
            ->countAllResults();
        if ($dependentes > 0) {
            return redirect()
                ->to(site_url("admin/modelos"))
                ->with(
                    "error",
                    "Não é possível excluir um modelo que ainda possui veículos.",
                );
        }
        (new ModeloModel())->delete((int) $id);
        return redirect()
            ->to(site_url("admin/modelos"))
            ->with("message", "Modelo excluído.");
    }
}
