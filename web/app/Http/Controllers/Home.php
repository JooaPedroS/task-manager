<?php
namespace App\Http\Controllers;

class Home extends Controller
{
    public function index()
    {

        $data = [
            'title' => 'Página Inicial',
        ];
        return view('pages.home.index', $data);
    }

    public function teste()
    {
        return redirect('/')
            ->with('success', 'Tarefa criada com sucesso!')
            ->withErrors("nao");

    }
}
