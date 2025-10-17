<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $dados = Cliente::all();

        return view('cliente.list', ['dados' => $dados]);
    }

    public function create()
    {
        return view('cliente.form');
    }

    private function validateRequest(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:100',
            'cpf' => 'required|max:14|unique:clientes,cpf',
            'telefone' => 'required|max:15',
            'email' => 'required|email|max:100',
            'endereco' => 'required|max:200',
        ], [
            'nome.required' => 'O :attribute é obrigatório',
            'cpf.required' => 'O :attribute é obrigatório',
            'cpf.unique' => 'Este :attribute já está cadastrado',
            'telefone.required' => 'O :attribute é obrigatório',
            'email.required' => 'O :attribute é obrigatório',
            'email.email' => 'O :attribute deve ser válido',
            'endereco.required' => 'O :attribute é obrigatório',
        ]);
    }

    public function store(Request $request)
    {
        $this->validateRequest($request);
        $data = $request->all();

        Cliente::create($data);

        return redirect('cliente');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $dado = Cliente::findOrFail($id);

        return view('cliente.form',
            [
                'dado' => $dado,
            ]
        );
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nome' => 'required|max:100',
            'cpf' => 'required|max:14|unique:clientes,cpf,' . $id,
            'telefone' => 'required|max:15',
            'email' => 'required|email|max:100',
            'endereco' => 'required|max:200',
        ], [
            'nome.required' => 'O :attribute é obrigatório',
            'cpf.required' => 'O :attribute é obrigatório',
            'cpf.unique' => 'Este :attribute já está cadastrado',
            'telefone.required' => 'O :attribute é obrigatório',
            'email.required' => 'O :attribute é obrigatório',
            'email.email' => 'O :attribute deve ser válido',
            'endereco.required' => 'O :attribute é obrigatório',
        ]);

        $data = $request->all();

        Cliente::updateOrCreate(['id' => $id], $data);

        return redirect('cliente');
    }

    public function destroy(string $id)
    {
        $dado = Cliente::findOrFail($id);

        $dado->delete();

        return redirect('cliente');
    }

    public function search(Request $request)
    {
        if (!empty($request->valor)) {
            $dados = Cliente::where(
                $request->tipo,
                'like',
                "%$request->valor%"
            )->get();
        } else {
            $dados = Cliente::all();
        }

        return view('cliente.list', ["dados" => $dados]);
    }
}
