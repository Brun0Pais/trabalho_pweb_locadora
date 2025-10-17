@extends('base')
@section('titulo', 'Listagem de Locações')
@section('conteudo')

    <h3>Listagem de Locações</h3>

    <div class="row">
        <div class="col">
            <form action="{{ route('locacao.search') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo" class="form-select">
                            <option value="filme">Filme</option>
                            <option value="cliente">Cliente</option>
                            <option value="status">Status</option>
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
                        <a class="btn btn-success" href="{{ url('/locacao/create') }}">
                            <i class="fa-solid fa-plus"></i> Nova Locação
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
                    <td>Filme</td>
                    <td>Cliente</td>
                    <td>Data Locação</td>
                    <td>Data Devolução Prevista</td>
                    <td>Data Devolução Real</td>
                    <td>Valor Total</td>
                    <td>Multa</td>
                    <td>Status</td>
                    <td>Ação</td>
                    <td>Ação</td>
                    <td>Ação</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($dados as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->filme->titulo ?? '' }}</td>
                        <td>{{ $item->cliente->nome ?? '' }}</td>
                        <td>{{ date('d/m/Y', strtotime($item->data_locacao)) }}</td>
                        <td>{{ date('d/m/Y', strtotime($item->data_devolucao_prevista)) }}</td>
                        <td>
                            @if($item->data_devolucao_real)
                                {{ date('d/m/Y', strtotime($item->data_devolucao_real)) }}
                            @else
                                -
                            @endif
                        </td>
                        <td>R$ {{ number_format($item->valor_total, 2, ',', '.') }}</td>
                        <td>R$ {{ number_format($item->multa, 2, ',', '.') }}</td>
                        <td>
                            @if($item->status == 'ativa')
                                <span class="badge bg-warning">Ativa</span>
                            @elseif($item->status == 'devolvida')
                                <span class="badge bg-success">Devolvida</span>
                            @else
                                <span class="badge bg-danger">Atrasada</span>
                            @endif
                        </td>
                        <td>
                            @if($item->status == 'ativa')
                                <form action="{{ route('locacao.devolver', $item->id) }}" method="post">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-info"
                                        onclick="return confirm('Confirmar devolução?')">
                                        <i class="fa-solid fa-rotate-left"></i> Devolver
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('locacao.edit', $item->id) }}" class="btn btn-outline-warning">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                        </td>
                        <td>
                            <form action="{{ route('locacao.destroy', $item->id) }}" method="post">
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
