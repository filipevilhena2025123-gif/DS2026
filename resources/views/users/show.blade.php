@extends('layouts.fo')

@section('title', 'Utilizador')

@section('content')
    <h1>Utilizador {{ $user['id'] }}</h1>

    <ul>
        <li><strong>Nome:</strong> {{ $user['name'] }}</li>
        <li><strong>Email:</strong> {{ $user['email'] }}</li>
    </ul>
@endsection

