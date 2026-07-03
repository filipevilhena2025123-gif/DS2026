@extends('layouts.fo')

@section('title', 'Mundial - Criar')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900">Adicionar jogo</h1>
        <p class="mt-1 text-sm text-slate-600">Preenche os dados do jogo para adicionar à tabela.</p>

        <form method="POST" action="/mundial/matches" class="mt-6">
            @csrf

            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700">Nome</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                </div>

                <div>
                    <label for="estimated_price" class="block text-sm font-semibold text-slate-700">Valor estimado (snacks)</label>
                    <input id="estimated_price" name="estimated_price" type="number" step="0.01" value="{{ old('estimated_price') }}" required class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                </div>

                <div>
                    <label for="paid_price" class="block text-sm font-semibold text-slate-700">Valor pago (snacks)</label>
                    <input id="paid_price" name="paid_price" type="number" step="0.01" value="{{ old('paid_price') }}" class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                    <div class="mt-1 text-xs text-slate-500">(opcional)</div>
                </div>

                <div>
                    <label for="user_id" class="block text-sm font-semibold text-slate-700">User que vai ceder a casa</label>
                    <select id="user_id" name="user_id" required class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900/30">
                    Criar
                </button>

                <a href="/mundial/matches" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
@endsection

