@extends('base')
@section('titulo', 'Listagem de Filmes')
@section('conteudo')

    <h3>Listagem de Filmes</h3>

    <div class="row">
        <div class="col">
            <form action="{{ route('filme.search') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select">
                            <option value="titulo">Título</option>
                            <option value="diretor">Diretor</option>
                            <option value="classificacao">Classificação</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Valor</label>
                        <input type="text" class="form-control" name="valor" placeholder="Pesquisar...">
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-magnifying-glass"></i> Buscar
                        </button>
                    </div>
                    <div class="col-md-3">
                        <a class="btn btn-success" href="{{ url('/filme/create') }}">
                            <i class="fa-solid fa-plus"></i> Novo
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <table class="table table-hover">
            <thead>
                <tr>
                    <td>#ID</td>
                    <td>Título</td>
                    <td>Diretor</td>
                    <td>Ano</td>
                    <td>Duração</td>
                    <td>Classificação</td>
                    <td>Categoria</td>
                    <td>Disponível</td>
                    <td>Ação</td>
                    <td>Ação</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($dados as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->titulo }}</td>
                        <td>{{ $item->diretor }}</td>
                        <td>{{ $item->ano_lancamento }}</td>
                        <td>{{ $item->duracao }} min</td>
                        <td>{{ $item->classificacao }}</td>
                        <td>{{ $item->categoria->nome }}</td>
                        <td>
                            @if($item->disponivel)
                                <span class="badge bg-success">Sim</span>
                            @else
                                <span class="badge bg-danger">Não</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('filme.edit', $item->id) }}" class="btn btn-outline-warning">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                        </td>
                        <td>
                            <form action="{{ route('filme.destroy', $item->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Deseja Remover o registro?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@stop
