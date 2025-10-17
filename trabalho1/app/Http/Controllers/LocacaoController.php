<?php

namespace App\Http\Controllers;

use App\Models\Locacao;
use App\Models\Filme;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LocacaoController extends Controller
{
    public function index()
    {
        $dados = Locacao::with(['filme', 'cliente'])->get();

        return view('locacao.list', ['dados' => $dados]);
    }

    public function create()
    {
        $filmes = Filme::where('disponivel', true)->orderBy('titulo')->get();
        $clientes = Cliente::orderBy('nome')->get();

        return view('locacao.form', [
            'filmes' => $filmes,
            'clientes' => $clientes
        ]);
    }

    private function validateRequest(Request $request)
    {
        $request->validate([
            'filme_id' => 'required|exists:filmes,id',
            'cliente_id' => 'required|exists:clientes,id',
            'data_locacao' => 'required|date',
            'data_devolucao_prevista' => 'required|date|after:data_locacao',
        ], [
            'filme_id.required' => 'O :attribute é obrigatório',
            'cliente_id.required' => 'O :attribute é obrigatório',
            'data_locacao.required' => 'A :attribute é obrigatória',
            'data_devolucao_prevista.required' => 'A :attribute é obrigatória',
            'data_devolucao_prevista.after' => 'A :attribute deve ser posterior a data de locação',
        ]);
    }

    public function store(Request $request)
    {
        $this->validateRequest($request);
        $data = $request->all();

        // Calcular valor total baseado no preço da categoria do filme
        $filme = Filme::findOrFail($data['filme_id']);
        $dataInicio = Carbon::parse($data['data_locacao']);
        $dataFim = Carbon::parse($data['data_devolucao_prevista']);
        $dias = $dataInicio->diffInDays($dataFim);

        $data['valor_total'] = $filme->categoria->preco_diario * $dias;
        $data['status'] = 'ativa';

        // Marcar filme como indisponível
        $filme->update(['disponivel' => false]);

        Locacao::create($data);

        return redirect('locacao');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $dado = Locacao::findOrFail($id);
        $filmes = Filme::orderBy('titulo')->get();
        $clientes = Cliente::orderBy('nome')->get();

        return view('locacao.form',
            [
                'dado' => $dado,
                'filmes' => $filmes,
                'clientes' => $clientes
            ]
        );
    }

    public function update(Request $request, string $id)
    {
        $this->validateRequest($request);
        $data = $request->all();

        Locacao::updateOrCreate(['id' => $id], $data);

        return redirect('locacao');
    }

    public function destroy(string $id)
    {
        $dado = Locacao::findOrFail($id);

        // Marcar filme como disponível novamente
        if ($dado->filme) {
            $dado->filme->update(['disponivel' => true]);
        }

        $dado->delete();

        return redirect('locacao');
    }

    public function search(Request $request)
    {
        if (!empty($request->valor)) {
            if ($request->tipo == 'filme') {
                $dados = Locacao::whereHas('filme', function($query) use ($request) {
                    $query->where('titulo', 'like', "%$request->valor%");
                })->get();
            } elseif ($request->tipo == 'cliente') {
                $dados = Locacao::whereHas('cliente', function($query) use ($request) {
                    $query->where('nome', 'like', "%$request->valor%");
                })->get();
            } else {
                $dados = Locacao::where(
                    $request->tipo,
                    'like',
                    "%$request->valor%"
                )->get();
            }
        } else {
            $dados = Locacao::all();
        }

        return view('locacao.list', ["dados" => $dados]);
    }

    public function devolver(string $id)
    {
        $locacao = Locacao::findOrFail($id);
        $dataDevolucao = Carbon::now();

        $locacao->update([
            'data_devolucao_real' => $dataDevolucao,
            'status' => 'devolvida'
        ]);

        // Calcular multa se houver atraso
        if ($dataDevolucao->gt($locacao->data_devolucao_prevista)) {
            $diasAtraso = $dataDevolucao->diffInDays($locacao->data_devolucao_prevista);
            $multa = $locacao->filme->categoria->preco_diario * $diasAtraso * 0.1; // 10% do valor diário por dia de atraso

            $locacao->update(['multa' => $multa]);
        }

        // Marcar filme como disponível
        $locacao->filme->update(['disponivel' => true]);

        return redirect('locacao');
    }
}
