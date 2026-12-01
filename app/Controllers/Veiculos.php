<?php

namespace App\Controllers;

use App\Models\VeiculoModel;

class Veiculos extends BaseController
{
    // Página inicial da loja (Vitrine / Listagem)
    public function index()
    {
        $model = new VeiculoModel();
        $dados['veiculos'] = $model->findAll();

        return view('veiculos/index', $dados);
    }

    // Página com o formulário para cadastrar um carro
    public function criar()
    {
        return view('veiculos/criar');
    }

    // Recebe os dados do formulário e salva no banco
    public function salvar()
    {
        $model = new VeiculoModel();

        $model->save([
            'marca'  => $this->request->getPost('marca'),
            'modelo' => $this->request->getPost('modelo'),
            'preco'  => $this->request->getPost('preco'),
            'cor'    => $this->request->getPost('cor'),
            'status' => $this->request->getPost('status'),
        ]);

        return redirect()->to('/veiculos');
    }
}