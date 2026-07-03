@extends('layouts.fo')

@section('title', 'Mundial - Matches')

@section('content')
    <h1>Mundial - Jogos</h1>

    <div style="margin:12px 0;">
        <a href="/mundial/matches/create" style="display:inline-block;padding:10px 14px;background:#111;color:#fff;text-decoration:none;border-radius:6px;">
            Adicionar jogo
        </a>
    </div>

    @if($matches->count() > 0)
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="flex items-center justify-between gap-4 border-b border-slate-200 bg-slate-50 px-5 py-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Tabela de Jogos</h2>
                    <p class="text-sm text-slate-600">Total: {{ $matches->count() }}</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-white">
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Nome</th>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Valor estimado (€)</th>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Valor pago (€)</th>

                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Diferença</th>
                            <th scope="col" class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">User casa</th>
                            <th scope="col" class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-600">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($matches as $match)
                            @php
                                $estimated = (float) $match->estimated_price;
                                $paid = $match->paid_price !== null ? (float) $match->paid_price : null;
                                $diff = $paid !== null ? $estimated - $paid : null;
                            @endphp
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-5 py-4 text-sm font-semibold text-slate-900">{{ $match->name }}</td>
                                <td class="px-5 py-4 text-sm text-slate-700">{{ number_format($estimated, 2, ',', '.') }}</td>
                                <td class="px-5 py-4 text-sm text-slate-700">
                                    @if($paid === null)
                                        —
                                    @else
                                        {{ number_format($paid, 2, ',', '.') }}
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-sm text-slate-700">
                                    @if($diff === null)
                                        —
                                    @else
                                        {{ number_format($diff, 2, ',', '.') }}
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-sm text-slate-700">{{ $match->user?->name ?? '—' }}</td>
                                <td class="px-5 py-4 text-right">
                                    <form method="POST" action="/mundial/matches/{{ $match->id }}" onsubmit="return confirm('Apagar este jogo?')" class="inline-flex">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900/30">
                                            Apagar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center">
            <p class="text-sm font-semibold text-slate-700">Nenhum jogo encontrado.</p>
        </div>
    @endif
@endsection

