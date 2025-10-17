<?php

namespace App\Http\Controllers;

use App\Models\Filme;
use App\Models\Categoria;
use Illuminate\Http\Request;

class FilmeController extends Controller
{
    public function index()
    {
        $dados = Filme::with('categoria')->get();

        return view('filme.list', ['dados' => $dados]);
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nome')->get();

        return view('filme.form', ['categorias' => $categorias]);
    }

    private function validateRequest(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:100',
            'sinopse' => 'required',
            'ano_lancamento' => 'required|integer',
            'duracao' => 'required|integer',
            'classificacao' => 'required',
            'diretor' => 'required|max:100',
            'categoria_id' => 'required|exists:categorias,id',
        ], [
            'titulo.required' => 'O :attribute é obrigatório',
            'sinopse.required' => 'A :attribute é obrigatória',
            'ano_lancamento.required' => 'O :attribute é obrigatório',
            'duracao.required' => 'A :attribute é obrigatória',
            'classificacao.required' => 'A :attribute é obrigatória',
            'diretor.required' => 'O :attribute é obrigatório',
            'categoria_id.required' => 'A :attribute é obrigatória',
        ]);
    }

    public function store(Request $request)
    {
        $this->validateRequest($request);
        $data = $request->all();

        Filme::create($data);

        return redirect('filme');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $dado = Filme::findOrFail($id);
        $categorias = Categoria::orderBy('nome')->get();

        return view('filme.form',
            [
                'dado' => $dado,
                'categorias' => $categorias
            ]
        );
    }

    public function update(Request $request, string $id)
    {
        $this->validateRequest($request);
        $data = $request->all();

        Filme::updateOrCreate(['id' => $id], $data);

        return redirect('filme');
    }

    public function destroy(string $id)
    {
        $dado = Filme::findOrFail($id);

        $dado->delete();

        return redirect('filme');
    }

    public function search(Request $request)
    {
        if (!empty($request->valor)) {
            $dados = Filme::where(
                $request->tipo,
                'like',
                "%$request->valor%"
            )->get();
        } else {
            $dados = Filme::all();
        }

        return view('filme.list', ["dados" => $dados]);
    }
}

