@extends('layouts.fo')

@section('title', 'Programação')

@section('content')
    <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white px-6 py-10 shadow-sm">
        <div class="absolute -right-24 -top-24 h-64 w-64 rounded-full bg-indigo-100 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-3xl relative">
            <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-indigo-50 px-3 py-1 text-xs font-semibold text-slate-700">
                Dev & Projetos
            </div>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Programação</h1>
            <p class="mt-3 text-slate-600">
                Curso para estruturar sua base e evoluir para projetos com mais segurança e clareza.
            </p>

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-base font-semibold text-slate-900">Você vai construir</h2>
                    <ul class="mt-2 space-y-2 text-sm text-slate-600">
                        <li>• Lógica e fundamentos</li>
                        <li>• Boas práticas</li>
                        <li>• Projetos e evolução contínua</li>
                    </ul>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-base font-semibold text-slate-900">Foco</h2>
                    <p class="mt-2 text-sm text-slate-600">Aprender fazendo, com exemplos que fazem sentido.</p>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="/cursos" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900/30">
                    Voltar aos cursos
                </a>
                <a href="/cursos/design" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                    Ver Design
                </a>
            </div>

        </div>
    </section>
@endsection

