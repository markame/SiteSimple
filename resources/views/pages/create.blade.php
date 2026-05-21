@extends('layouts.app')

@section('title', 'Criar Postagem')

@section('content')

    <section class="form-container">

        <h2>Nova Postagem</h2>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('postagens.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="titulo">Título</label>

                <input
                    type="text"
                    name="titulo"
                    id="titulo"
                    value="{{ old('titulo') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="autor">Autor</label>

                <input
                    type="text"
                    name="autor"
                    id="autor"
                    value="{{ old('autor') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="texto">Texto</label>

                <textarea
                    name="texto"
                    id="texto"
                    rows="8"
                    required
                >{{ old('texto') }}</textarea>
            </div>

            <div class="form-group">
                <label for="imagem">Imagem</label>

                <input
                    type="file"
                    name="imagem"
                    id="imagem"
                    accept="image/*"
                >
            </div>

            <div class="form-group">
                <label for="ativo">Status</label>

                <select name="ativo" id="ativo">
                    <option value="1">Ativo</option>
                    <option value="0">Inativo</option>
                </select>
            </div>

            <button type="submit">
                Publicar
            </button>
        </form>
        <hr>

        <h2>Postagens cadastradas</h2>

        <table border="1" width="100%" cellpadding="8">
            <thead>
            <tr>
                <th>Imagem</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Texto</th>
                <th>Status</th>
                <th>Nova Imagem</th>
                <th>Ações</th>
            </tr>
            </thead>

            <tbody>
            @forelse($postagens as $postagem)

                <form
                    id="update-{{ $postagem->id }}"
                    action="{{ route('postagens.update', $postagem->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')
                </form>

                <tr>
                    <td>
                        @if($postagem->imagem)
                            <img
                                src="{{ asset('storage/' . $postagem->imagem) }}"
                                width="80"
                            >
                        @else
                            Sem imagem
                        @endif
                    </td>

                    <td>
                        <input
                            form="update-{{ $postagem->id }}"
                            type="text"
                            name="titulo"
                            value="{{ $postagem->titulo }}"
                        >
                    </td>

                    <td>
                        <input
                            form="update-{{ $postagem->id }}"
                            type="text"
                            name="autor"
                            value="{{ $postagem->autor }}"
                        >
                    </td>

                    <td>
                    <textarea
                        form="update-{{ $postagem->id }}"
                        name="texto"
                        rows="3"
                    >{{ $postagem->texto }}</textarea>
                    </td>

                    <td>
                        <select
                            form="update-{{ $postagem->id }}"
                            name="ativo"
                        >
                            <option value="1" {{ $postagem->ativo ? 'selected' : '' }}>
                                Ativo
                            </option>

                            <option value="0" {{ !$postagem->ativo ? 'selected' : '' }}>
                                Inativo
                            </option>
                        </select>
                    </td>

                    <td>
                        <input
                            form="update-{{ $postagem->id }}"
                            type="file"
                            name="imagem"
                            accept="image/*"
                        >
                    </td>

                    <td>
                        <button
                            form="update-{{ $postagem->id }}"
                            type="submit"
                        >
                            Salvar
                        </button>

                        <form
                            action="{{ route('postagens.destroy', $postagem->id) }}"
                            method="POST"
                            onsubmit="return confirm('Deseja excluir esta postagem?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="7">
                        Nenhuma postagem cadastrada.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </section>

@endsection
