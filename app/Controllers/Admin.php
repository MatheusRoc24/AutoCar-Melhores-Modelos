<?php

namespace App\Controllers;

use App\Models\MarcaModel;
use App\Models\ModeloModel;
use App\Models\VeiculosModel;

class Admin extends BaseController
{
    public function index()
    {
        return redirect()->to(
            site_url(
                session()->get("admin_id") ? "admin/dashboard" : "admin/login",
            ),
        );
    }

    public function dashboard()
    {
        return view("admin/dashboard", [
            "title" => "Dashboard",
            "totalVeiculos" => (new VeiculosModel())->countAllResults(),
            "totalMarcas" => (new MarcaModel())->countAllResults(),
            "totalModelos" => (new ModeloModel())->countAllResults(),
        ]);
    }

    public function login()
    {
        if (session()->get("admin_id")) {
            return redirect()->to(site_url("admin/dashboard"));
        }
        return view("admin/login", ["title" => "Entrar"]);
    }

    public function autenticar()
    {
        $rules = ["email" => "required|valid_email", "senha" => "required"];
        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with("errors", $this->validator->getErrors());
        }

        $usuario = (new \App\Models\UsuariosModel())
            ->where("email", $this->request->getPost("email"))
            ->first();
        if (
            !$usuario ||
            !password_verify(
                (string) $this->request->getPost("senha"),
                $usuario["senha"],
            )
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with("error", "E-mail ou senha inválidos.");
        }
        session()->regenerate();
        session()->set([
            "admin_id" => $usuario["id"],
            "admin_nome" => $usuario["nome"],
        ]);
        return redirect()->to(site_url("admin/dashboard"));
    }

    public function primeiroAcesso()
    {
        if ((new \App\Models\UsuariosModel())->countAllResults() > 0) {
            return redirect()->to(site_url("admin/login"));
        }
        return view("admin/primeiro_acesso", ["title" => "Primeiro acesso"]);
    }

    public function criarPrimeiroAdmin()
    {
        $users = new \App\Models\UsuariosModel();
        if ($users->countAllResults() > 0) {
            return redirect()->to(site_url("admin/login"));
        }
        $rules = [
            "nome" => "required|min_length[2]|max_length[120]",
            "email" => "required|valid_email|is_unique[usuarios.email]",
            "senha" => "required|min_length[8]",
            "confirmar_senha" => "required|matches[senha]",
        ];
        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with("errors", $this->validator->getErrors());
        }
        $users->insert([
            "nome" => trim($this->request->getPost("nome")),
            "email" => strtolower(trim($this->request->getPost("email"))),
            "senha" => password_hash(
                (string) $this->request->getPost("senha"),
                PASSWORD_DEFAULT,
            ),
        ]);
        return redirect()
            ->to(site_url("admin/login"))
            ->with(
                "message",
                "Administrador criado. Entre com suas credenciais.",
            );
    }

    public function sair()
    {
        session()->remove(["admin_id", "admin_nome"]);
        session()->regenerate(true);
        return redirect()->to(site_url("admin/login"));
    }
}
