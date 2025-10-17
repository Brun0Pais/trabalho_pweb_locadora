@extends('base')
@section('titulo', 'Formulário Categoria')
@section('conteudo')

    @php
        if (!empty($dado->id)) {
            $action = route('categoria.update', $dado->id);
        } else {
            $action = route('categoria.store');
        }
    @endphp

    <h3>Formulário Categoria</h3>

    <form action="{{ $action }}" method="post">
        @csrf

        @if (!empty($dado->id))
            @method('put')
        @endif

        <input type="hidden" name="id" value="{{ old('id', $dado->id ?? '') }}">

        <div class="row">
            <div class="col-md-6">
                <label for="">Nome</label>
                <input type="text" class="form-control" name="nome" value="{{ old('nome', $dado->nome ?? '') }}">
            </div>
            <div class="col-md-6">
                <label for="">Preço Diário</label>
                <input type="number" step="0.01" class="form-control" name="preco_diario" value="{{ old('preco_diario', $dado->preco_diario ?? '') }}">
            </div>
        </div>

        <div class="row mt-3">
            <div class="col">
                <label for="">Descrição</label>
                <textarea class="form-control" name="descricao" rows="3">{{ old('descricao', $dado->descricao ?? '') }}</textarea>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col">
                <button type="submit" class="btn btn-success">
                    {{ !empty($dado->id) ? 'Atualizar' : 'Salvar' }}
                </button>
                <a href="{{ url('categoria') }}" class="btn btn-primary">Voltar</a>
            </div>
        </div>
    </form>
@stop
