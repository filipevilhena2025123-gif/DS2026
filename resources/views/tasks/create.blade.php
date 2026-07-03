@extends('layouts.fo')

@section('title', 'Criar Task')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
        <h1 style="margin:0;">Criar Task</h1>
        <button type="button" onclick="window.close()" style="cursor:pointer;padding:8px 12px;">Fechar</button>
    </div>

    <hr>

    <form method="POST" action="/tasks">
        @csrf

        <div style="margin-bottom:12px;">
            <label for="name"><b>Nome</b></label><br>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required style="width:320px;padding:6px;">
        </div>

        <div style="margin-bottom:12px;">
            <label for="description"><b>Descrição</b></label><br>
            <input id="description" name="description" type="text" value="{{ old('description') }}" required style="width:320px;padding:6px;">
        </div>

        <div style="margin-bottom:12px;">
            <label for="due_date"><b>Due date</b></label><br>
            <input id="due_date" name="due_date" type="date" value="{{ old('due_date') }}" required style="width:240px;padding:6px;">
        </div>

        <div style="margin-bottom:12px;">
            <label for="status"><b>Status</b></label><br>
            <select id="status" name="status" required style="width:240px;padding:6px;">
                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Concluída</option>
                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Pendente</option>
            </select>
        </div>

        <div style="margin-bottom:12px;">
            <label for="responsible"><b>Responsável</b></label><br>
            <input id="responsible" name="responsible" type="text" value="{{ old('responsible') }}" placeholder="(opcional)" style="width:320px;padding:6px;">
        </div>

        <button type="submit" style="cursor:pointer;padding:10px 14px;">Criar</button>
    </form>
@endsection

