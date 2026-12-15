<?php
namespace App\Controllers;

use App\Models\MarcaModel;
use App\Models\ModeloModel;

class Marcas extends BaseController
{
    public function index()
    {
        $model = new MarcaModel();
        $editing = $this->request->getGet("edit");
        return view("admin/marcas", [
            "title" => "Marcas",
            "marcas" => $model->findAll(),
            "editing" => $editing ? $model->find((int) $editing) : null,
        ]);
    }
    public function salvar()
    {
        $rules = ["nome" => "required|min_length[2]|max_length[120]"];
        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with("errors", $this->validator->getErrors());
        }
        $id = $this->request->getPost("id");
        $model = new MarcaModel();
        $data = ["nome" => trim($this->request->getPost("nome"))];
        $id ? $model->update((int) $id, $data) : $model->insert($data);
        return redirect()
            ->to(site_url("admin/marcas"))
            ->with("message", "Marca salva.");
    }
    public function excluir($id)
    {
        $dependentes = (new ModeloModel())
            ->where("marca_id", (int) $id)
            ->countAllResults();
        if ($dependentes > 0) {
            return redirect()
                ->to(site_url("admin/marcas"))
                ->with(
                    "error",
                    "Não é possível excluir uma marca que ainda possui modelos.",
                );
        }
        (new MarcaModel())->delete((int) $id);
        return redirect()
            ->to(site_url("admin/marcas"))
            ->with("message", "Marca excluída.");
    }
}
