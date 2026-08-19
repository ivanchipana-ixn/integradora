@extends('layouts.base')
@section('title', 'Nuevo libro - Librería El Lápiz')
@section('content')
    <h1>
        Registrar nuevo libro
    </h1>
    @if ($errors->any())
        <div class="errores">
            <h2>
                Hay algunos errores:
            </h2>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    <form
        action="/libros/nuevo"
        method="POST"
        class="formulario"
    >
        @csrf
        <div class="campo">
            <label for="titulo">
                Título del libro
            </label>
            <input
                type="text"
                id="titulo"
                name="titulo"
                value="{{ old('titulo') }}"
            >
        </div>
        <div class="campo">
            <label for="precio">
                Precio en Bs
            </label>
            <input
                type="number"
                id="precio"
                name="precio"
                value="{{ old('precio') }}"
            >
        </div>
        <button
            type="submit"
            class="boton"
        >
            Registrar libro
        </button>
    </form>
    <div class="volver">
        <a href="/libros">
            ← Volver al catálogo
        </a>
    </div>
@endsection