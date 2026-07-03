@extends('layouts.fo')

@section('title', 'Apagar Utilizador')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
        <h1 style="margin:0;">Apagar Utilizador #{{ $user->id }}</h1>
        <button type="button" onclick="window.close()" style="cursor:pointer;padding:8px 12px;">Fechar</button>
    </div>

    <hr>

    <p>Tem certeza que pretende apagar <b>{{ $user->name }}</b>?</p>

    <form method="POST" action="/users/{{ $user->id }}/delete">
        @csrf

        <button type="submit" style="cursor:pointer;padding:10px 14px;background:#d9534f;color:white;border:none;">Confirmar delete</button>
    </form>
@endsection

