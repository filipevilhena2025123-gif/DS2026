@extends('layouts.fo')

@section('title', 'Sobre')

@section('content')
    <section class="rounded-3xl border border-slate-200 bg-white px-6 py-10 shadow-sm">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                Sobre o projeto
            </div>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Sobre</h1>
            <p class="mt-3 text-slate-600">
                DS2026 é um projeto de exemplo com Laravel e Tailwind. O objetivo é demonstrar uma base limpa, moderna e fácil de evoluir.
            </p>

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-base font-semibold text-slate-900">Design</h2>
                    <p class="mt-2 text-sm text-slate-600">Componentes com cards, grid responsivo e botões com hover.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-base font-semibold text-slate-900">Tailwind</h2>
                    <p class="mt-2 text-sm text-slate-600">Classes utilitárias para manter o layout consistente.</p>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="/teste" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900/30">
                    Ver cursos
                </a>
                <a href="/mundial/matches" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                    Ir para Mundial
                </a>
            </div>
        </div>
    </section>
@endsection


