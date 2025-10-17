@extends('base')
@section('titulo', 'Formulário Locação')
@section('conteudo')

    @php
        if (!empty($dado->id)) {
            $action = route('locacao.update', $dado->id);
        } else {
            $action = route('locacao.store');
        }
    @endphp

    <h3>Formulário Locação</h3>

    <form action="{{ $action }}" method="post">
        @csrf

        @if (!empty($dado->id))
            @method('put')
        @endif

        <input type="hidden" name="id" value="{{ old('id', $dado->id ?? '') }}">

        <div class="row">
            <div class="col-md-6">
                <label for="">Filme</label>
                <select name="filme_id" class="form-select">
                    @foreach ($filmes as $item)
                        <option value="{{ $item->id }}"
                            {{ old('filme_id', $dado->filme_id ?? '') == $item->id ? 'selected' : '' }}>
                            {{ $item->titulo }} - {{ $item->categoria->nome }} (R$ {{ number_format($item->categoria->preco_diario, 2, ',', '.') }}/dia)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="">Cliente</label>
                <select name="cliente_id" class="form-select">
                    @foreach ($clientes as $item)
                        <option value="{{ $item->id }}"
                            {{ old('cliente_id', $dado->cliente_id ?? '') == $item->id ? 'selected' : '' }}>
                            {{ $item->nome }} - {{ $item->cpf }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label for="">Data Locação</label>
                <input type="date" class="form-control" name="data_locacao" value="{{ old('data_locacao', $dado->data_locacao ?? date('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label for="">Data Devolução Prevista</label>
                <input type="date" class="form-control" name="data_devolucao_prevista" value="{{ old('data_devolucao_prevista', $dado->data_devolucao_prevista ?? date('Y-m-d', strtotime('+7 days'))) }}">
            </div>
            <div class="col-md-4">
                <label for="">Status</label>
                <select name="status" class="form-select">
                    <option value="ativa" {{ (old('status', $dado->status ?? '') == 'ativa') ? 'selected' : '' }}>Ativa</option>
                    <option value="devolvida" {{ (old('status', $dado->status ?? '') == 'devolvida') ? 'selected' : '' }}>Devolvida</option>
                    <option value="atrasada" {{ (old('status', $dado->status ?? '') == 'atrasada') ? 'selected' : '' }}>Atrasada</option>
                </select>
            </div>
        </div>

        @if(!empty($dado->id))
        <div class="row mt-3">
            <div class="col-md-6">
                <label for="">Data Devolução Real</label>
                <input type="date" class="form-control" name="data_devolucao_real" value="{{ old('data_devolucao_real', $dado->data_devolucao_real ?? '') }}">
            </div>
            <div class="col-md-6">
                <label for="">Multa</label>
                <input type="number" step="0.01" class="form-control" name="multa" value="{{ old('multa', $dado->multa ?? '0') }}">
            </div>
        </div>
        @endif

        <div class="row mt-3">
            <div class="col">
                <button type="submit" class="btn btn-success">
                    {{ !empty($dado->id) ? 'Atualizar' : 'Salvar' }}
                </button>
                <a href="{{ url('locacao') }}" class="btn btn-primary">Voltar</a>
            </div>
        </div>
    </form>
@stop
