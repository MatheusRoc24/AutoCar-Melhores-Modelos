<?php

namespace App\Controllers;

use App\Models\ModeloModel;
use App\Models\VeiculosModel;

class Veiculos extends BaseController
{
    public function index()
    {
        $veiculos = (new VeiculosModel())
            ->select(
                "veiculos.*, modelos.nome AS modelo_nome, marcas.nome AS marca_nome",
            )
            ->join("modelos", "modelos.id = veiculos.modelo_id")
            ->join("marcas", "marcas.id = modelos.marca_id")
            ->findAll();

        return view("admin/veiculos", [
            "title" => "Veículos",
            "veiculos" => $veiculos,
        ]);
    }

    public function novo()
    {
        return view("admin/cadastrar_veiculo", [
            "title" => "Cadastrar veículo",
            "veiculo" => null,
            "modelos" => $this->modelosComMarca(),
        ]);
    }

    public function editar($id)
    {
        $veiculo = (new VeiculosModel())->find((int) $id);

        if (!$veiculo) {
            return redirect()
                ->to(site_url("admin/veiculos"))
                ->with("error", "Veículo não encontrado.");
        }

        return view("admin/editar_veiculo", [
            "title" => "Editar veículo",
            "veiculo" => $veiculo,
            "modelos" => $this->modelosComMarca(),
        ]);
    }

    public function salvar()
    {
        $rules = [
            "modelo_id" => "required|is_natural_no_zero",
            "ano" =>
                "required|integer|greater_than[1900]|less_than_equal_to[" .
                (date("Y") + 1) .
                "]",
            "preco" => "required|decimal|greater_than[0]",
        ];

        $upload = $this->request->getFile("imagem");

        if ($upload && $upload->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules["imagem"] = implode("|", [
                "uploaded[imagem]",
                "is_image[imagem]",
                "mime_in[imagem,image/jpg,image/jpeg,image/png,image/webp]",
                "max_size[imagem,5120]",
            ]);
        }

        if (!$this->validate($rules)) {
            return redirect()
                ->back()
                ->withInput()
                ->with("errors", $this->validator->getErrors());
        }

        $modeloId = (int) $this->request->getPost("modelo_id");

        if (!(new ModeloModel())->find($modeloId)) {
            return redirect()
                ->back()
                ->withInput()
                ->with("error", "Selecione um modelo cadastrado.");
        }

        $id = (int) $this->request->getPost("id");
        $model = new VeiculosModel();
        $veiculoAnterior = $id ? $model->find($id) : null;

        $data = [
            "modelo_id" => $modeloId,
            "ano" => (int) $this->request->getPost("ano"),
            "preco" => (float) $this->request->getPost("preco"),
        ];

        if ($upload && $upload->isValid() && !$upload->hasMoved()) {
            $image = service("image")->withFile($upload->getTempName());
            $image->resize(1200, 800, true, "width");

            $imageName =
                pathinfo($upload->getRandomName(), PATHINFO_FILENAME) . ".webp";
            $destination = FCPATH . "uploads/veiculos/";

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $image->save($destination . $imageName, 78);
            $data["imagem"] = "uploads/veiculos/" . $imageName;
        }

        if ($id > 0) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        if (
            isset($data["imagem"]) &&
            !empty($veiculoAnterior["imagem"]) &&
            str_starts_with($veiculoAnterior["imagem"], "uploads/veiculos/")
        ) {
            $imagemAntiga = FCPATH . $veiculoAnterior["imagem"];

            if (is_file($imagemAntiga)) {
                unlink($imagemAntiga);
            }
        }

        return redirect()
            ->to(site_url("admin/veiculos"))
            ->with("message", "Veículo salvo.");
    }

    public function excluir($id)
    {
        $model = new VeiculosModel();
        $veiculo = $model->find((int) $id);

        if ($veiculo) {
            $model->delete((int) $id);

            if (
                !empty($veiculo["imagem"]) &&
                str_starts_with($veiculo["imagem"], "uploads/veiculos/")
            ) {
                $imagem = FCPATH . $veiculo["imagem"];

                if (is_file($imagem)) {
                    unlink($imagem);
                }
            }
        }

        return redirect()
            ->to(site_url("admin/veiculos"))
            ->with("message", "Veículo excluído.");
    }

    private function modelosComMarca(): array
    {
        return (new ModeloModel())
            ->select("modelos.id, modelos.nome, marcas.nome AS marca_nome")
            ->join("marcas", "marcas.id = modelos.marca_id")
            ->findAll();
    }
}
