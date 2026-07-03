@extends('layouts.fo')

@section('title', 'Marketing')

@section('content')
    <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white px-6 py-10 shadow-sm">
        <div class="absolute -right-24 -top-24 h-64 w-64 rounded-full bg-emerald-100 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-3xl relative">
            <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-slate-700">
                Estratégia & Crescimento
            </div>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Marketing</h1>
            <p class="mt-3 text-slate-600">
                Curso para aprender comunicação, estratégia e como medir resultados com clareza.
            </p>

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-base font-semibold text-slate-900">Tópicos</h2>
                    <ul class="mt-2 space-y-2 text-sm text-slate-600">
                        <li>• Posicionamento</li>
                        <li>• Conteúdo e clareza</li>
                        <li>• Métricas e evolução</li>
                    </ul>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-base font-semibold text-slate-900">Objetivo</h2>
                    <p class="mt-2 text-sm text-slate-600">Criar uma base para campanhas mais consistentes e mensuráveis.</p>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="/cursos" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900/30">
                    Voltar aos cursos
                </a>
                <a href="/cursos/ciberseguranca" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                    Ver Cibersegurança
                </a>
            </div>

        </div>
    </section>
@endsection

