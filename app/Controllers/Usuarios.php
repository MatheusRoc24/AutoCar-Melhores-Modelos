<?php
namespace App\Controllers;

use App\Models\UsuariosModel;

class Usuarios extends BaseController
{
    public function index()
    {
        $model = new UsuariosModel();
        $editing = $this->request->getGet("edit");
        return view("admin/usuarios", [
            "title" => "Usuários",
            "usuarios" => $model->findAll(),
            "editing" => $editing ? $model->find((int) $editing) : null,
        ]);
    }
    public function salvar()
    {
        $id = (int) $this->request->getPost("id");
        $rules = [
            "nome" => "required|min_length[2]|max_length[120]",
            "email" => "required|valid_email",
        ];
        $rules["email"] .= $id
            ? "|is_unique[usuarios.email,id," . $id . "]"
            : "|is_unique[usuarios.email]";
        if (!$id || $this->request->getPost("senha")) {
            $rules["senha"] = "required|min_length[8]";
        }
        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with("errors", $this->validator->getErrors());
        }
        $data = [
            "nome" => trim($this->request->getPost("nome")),
            "email" => strtolower(trim($this->request->getPost("email"))),
        ];
        if ($this->request->getPost("senha")) {
            $data["senha"] = password_hash(
                (string) $this->request->getPost("senha"),
                PASSWORD_DEFAULT,
            );
        }
        $model = new UsuariosModel();
        $id ? $model->update($id, $data) : $model->insert($data);
        return redirect()
            ->to(site_url("admin/usuarios"))
            ->with("message", "Usuário salvo.");
    }
    public function excluir($id)
    {
        if ((int) $id === (int) session()->get("admin_id")) {
            return redirect()
                ->to(site_url("admin/usuarios"))
                ->with("error", "Não é possível excluir a própria conta.");
        }
        (new UsuariosModel())->delete((int) $id);
        return redirect()
            ->to(site_url("admin/usuarios"))
            ->with("message", "Usuário excluído.");
    }
}
