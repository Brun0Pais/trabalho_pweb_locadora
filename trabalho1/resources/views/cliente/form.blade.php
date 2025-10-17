@extends('base')
@section('titulo', 'Formulário Cliente')
@section('conteudo')

    @php
        if (!empty($dado->id)) {
            $action = route('cliente.update', $dado->id);
        } else {
            $action = route('cliente.store');
        }
    @endphp

    <h3>Formulário Cliente</h3>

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
                <label for="">CPF</label>
                <input type="text" class="form-control" name="cpf" value="{{ old('cpf', $dado->cpf ?? '') }}">
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label for="">Telefone</label>
                <input type="text" class="form-control" name="telefone" value="{{ old('telefone', $dado->telefone ?? '') }}">
            </div>
            <div class="col-md-6">
                <label for="">Email</label>
                <input type="email" class="form-control" name="email" value="{{ old('email', $dado->email ?? '') }}">
            </div>
        </div>

        <div class="row mt-3">
            <div class="col">
                <label for="">Endereço</label>
                <input type="text" class="form-control" name="endereco" value="{{ old('endereco', $dado->endereco ?? '') }}">
            </div>
        </div>

        <div class="row mt-3">
            <div class="col">
                <button type="submit" class="btn btn-success">
                    {{ !empty($dado->id) ? 'Atualizar' : 'Salvar' }}
                </button>
                <a href="{{ url('cliente') }}" class="btn btn-primary">Voltar</a>
            </div>
        </div>
    </form>
@stop
