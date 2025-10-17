@extends('base')
@section('titulo', 'Formulário Filme')
@section('conteudo')

    @php
        if (!empty($dado->id)) {
            $action = route('filme.update', $dado->id);
        } else {
            $action = route('filme.store');
        }
    @endphp

    <h3>Formulário Filme</h3>

    <form action="{{ $action }}" method="post">
        @csrf

        @if (!empty($dado->id))
            @method('put')
        @endif

        <input type="hidden" name="id" value="{{ old('id', $dado->id ?? '') }}">

        <div class="row">
            <div class="col-md-6">
                <label for="">Título</label>
                <input type="text" class="form-control" name="titulo" value="{{ old('titulo', $dado->titulo ?? '') }}">
            </div>
            <div class="col-md-6">
                <label for="">Diretor</label>
                <input type="text" class="form-control" name="diretor" value="{{ old('diretor', $dado->diretor ?? '') }}">
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <label for="">Ano Lançamento</label>
                <input type="number" class="form-control" name="ano_lancamento" value="{{ old('ano_lancamento', $dado->ano_lancamento ?? '') }}">
            </div>
            <div class="col-md-4">
                <label for="">Duração (min)</label>
                <input type="number" class="form-control" name="duracao" value="{{ old('duracao', $dado->duracao ?? '') }}">
            </div>
            <div class="col-md-4">
                <label for="">Classificação</label>
                <select name="classificacao" class="form-select">
                    <option value="L" {{ (old('classificacao', $dado->classificacao ?? '') == 'L') ? 'selected' : '' }}>L</option>
                    <option value="10" {{ (old('classificacao', $dado->classificacao ?? '') == '10') ? 'selected' : '' }}>10</option>
                    <option value="12" {{ (old('classificacao', $dado->classificacao ?? '') == '12') ? 'selected' : '' }}>12</option>
                    <option value="14" {{ (old('classificacao', $dado->classificacao ?? '') == '14') ? 'selected' : '' }}>14</option>
                    <option value="16" {{ (old('classificacao', $dado->classificacao ?? '') == '16') ? 'selected' : '' }}>16</option>
                    <option value="18" {{ (old('classificacao', $dado->classificacao ?? '') == '18') ? 'selected' : '' }}>18</option>
                </select>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label for="">Categoria</label>
                <select name="categoria_id" class="form-select">
                    @foreach ($categorias as $item)
                        <option value="{{ $item->id }}"
                            {{ old('categoria_id', $dado->categoria_id ?? '') == $item->id ? 'selected' : '' }}>
                            {{ $item->nome }} - R$ {{ number_format($item->preco_diario, 2, ',', '.') }}/dia
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="">Disponível</label>
                <select name="disponivel" class="form-select">
                    <option value="1" {{ (old('disponivel', $dado->disponivel ?? 1) == 1) ? 'selected' : '' }}>Sim</option>
                    <option value="0" {{ (old('disponivel', $dado->disponivel ?? 1) == 0) ? 'selected' : '' }}>Não</option>
                </select>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col">
                <label for="">Sinopse</label>
                <textarea class="form-control" name="sinopse" rows="4">{{ old('sinopse', $dado->sinopse ?? '') }}</textarea>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col">
                <button type="submit" class="btn btn-success">
                    {{ !empty($dado->id) ? 'Atualizar' : 'Salvar' }}
                </button>
                <a href="{{ url('filme') }}" class="btn btn-primary">Voltar</a>
            </div>
        </div>
    </form>
@stop
