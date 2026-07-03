  n@extends('layouts.fo')

@section('title', 'Criar Utilizador')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
        <h1 style="margin:0;">Criar Utilizador</h1>
        <button type="button" onclick="window.close()" style="cursor:pointer;padding:8px 12px;">Fechar</button>
    </div>

    <hr>

    <form method="POST" action="/users">
        @csrf

        <div style="margin-bottom:12px;">
            <label for="name"><b>Nome</b></label><br>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required style="width:320px;padding:6px;">
        </div>

        <div style="margin-bottom:12px;">
            <label for="email"><b>Email</b></label><br>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required style="width:320px;padding:6px;">
        </div>

        <div style="margin-bottom:12px;">
            <label for="password"><b>Password</b></label><br>
            <input id="password" name="password" type="password" required style="width:320px;padding:6px;">
        </div>

        <div style="margin-bottom:12px;">
            <label for="password_confirmation"><b>Confirmar password</b></label><br>
            <input id="password_confirmation" name="password_confirmation" type="password" required style="width:320px;padding:6px;">
        </div>

        <button type="submit" style="cursor:pointer;padding:10px 14px;">Criar</button>
    </form>
@endsection

