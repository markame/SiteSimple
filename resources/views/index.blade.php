@extends('layouts.app')

@section('title', 'Meu Blog')

@section('content')

    <section class="topo">

        <a href="{{ route('postagens.create') }}" class="btn">
            Nova Postagem
        </a>

    </section>

    @if(session('success'))

        <div class="sucesso">
            {{ session('success') }}
        </div>

    @endif

    <section class="postagens">

        @forelse($postagens as $postagem)

            <article class="card-postagem">

                @if($postagem->imagem)

                    <img
                        src="{{ asset('storage/' . $postagem->imagem) }}"
                        alt="{{ $postagem->titulo }}"
                        class="imagem-post"
                    >

                @endif

                <h2>
                    {{ $postagem->titulo }}
                </h2>

                <p class="autor">
                    <strong>Autor:</strong>
                    {{ $postagem->autor }}
                </p>

                <p class="texto">
                    {{ $postagem->texto }}
                </p>

                <p class="status">
                    <strong>Status:</strong>

                    @if($postagem->ativo)
                        Ativo
                    @else
                        Inativo
                    @endif
                </p>

            </article>

        @empty

            <p>
                Nenhuma postagem cadastrada.
            </p>

        @endforelse

    </section>

@endsection
