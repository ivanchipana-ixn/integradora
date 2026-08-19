@extends('layouts.base')

@section('title', 'Librería El Lápiz')

@section('content')

    <h1>
        Librería El Lápiz
    </h1>

    <p class="presentacion">
        Bienvenidos a Librería El Lápiz, un espacio donde
        encontrarás libros para aprender, disfrutar y descubrir
        nuevas historias.
    </p>


    <div class="contador">
        Hay {{ count($libros) }} libros en el catálogo.
    </div>


    <section class="catalogo">
        <h2>
            Catálogo de libros
        </h2>

        @if (count($libros) > 0)
            @foreach ($libros as $libro)
                <article class="libro">
                    <h3>
                        {{ $libro->titulo }}
                    </h3>
                    <p>
                        Precio:
                        <strong>
                            {{ $libro->precio }} Bs
                        </strong>
                    </p>
                </article>
            @endforeach
        @else
            <p class="sin-libros">
                Todavía no hay libros registrados en el catálogo.
            </p>
        @endif

    </section>
    <p class="atendido">
        Catálogo atendido por Ivan Carlos Chipana Ramos
    </p>
    <div class="boton-container">
        <a
            href="/libros/nuevo"
            class="boton"
        >
            Registrar nuevo libro
        </a>
    </div>
@endsection