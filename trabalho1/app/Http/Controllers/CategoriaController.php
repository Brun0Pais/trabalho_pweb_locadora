<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $dados = Categoria::all();

        return view('categoria.list', ['dados' => $dados]);
    }

    public function create()
    {
        return view('categoria.form');
    }

    private function validateRequest(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:50',
            'descricao' => 'nullable|string',
            'preco_diario' => 'required|numeric|min:0',
        ], [
            'nome.required' => 'O :attribute é obrigatório',
            'preco_diario.required' => 'O :attribute é obrigatório',
            'preco_diario.numeric' => 'O :attribute deve ser numérico',
            'preco_diario.min' => 'O :attribute deve ser maior que zero',
        ]);
    }

    public function store(Request $request)
    {
        $this->validateRequest($request);
        $data = $request->all();

        Categoria::create($data);

        return redirect('categoria');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $dado = Categoria::findOrFail($id);

        return view('categoria.form',
            [
                'dado' => $dado,
            ]
        );
    }

    public function update(Request $request, string $id)
    {
        $this->validateRequest($request);
        $data = $request->all();

        Categoria::updateOrCreate(['id' => $id], $data);

        return redirect('categoria');
    }

    public function destroy(string $id)
    {
        $dado = Categoria::findOrFail($id);

        $dado->delete();

        return redirect('categoria');
    }

    public function search(Request $request)
    {
        if (!empty($request->valor)) {
            $dados = Categoria::where(
                $request->tipo,
                'like',
                "%$request->valor%"
            )->get();
        } else {
            $dados = Categoria::all();
        }

        return view('categoria.list', ["dados" => $dados]);
    }
}
