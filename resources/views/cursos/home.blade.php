@extends('layouts.fo')

@section('title', 'Home')

@section('content')
    <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-br from-indigo-50 via-white to-slate-50 px-6 py-10 shadow-sm">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-700">
                <span class="h-2 w-2 rounded-full bg-indigo-600"></span>
                Projeto • DS2026
            </div>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                Bem-vindo ao DS2026
            </h1>
            <p class="mt-3 text-slate-600">Painel inicial - uma base pronta para você evoluir com Tailwind + Laravel.</p>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="/cursos" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900/30">
                    Começar pelos cursos
                </a>
                <a href="/sobre" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                    Ver sobre o projeto
                </a>
            </div>
        </div>

        <div aria-hidden="true" class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-indigo-200/50 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-slate-200/60 blur-3xl"></div>
    </section>

    <section class="mt-8">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <h2 class="text-lg font-semibold text-slate-900">Recursos</h2>
                <p class="mt-2 text-slate-600">Liste funcionalidades do seu app aqui para referência rápida.</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <h2 class="text-lg font-semibold text-slate-900">Documentação</h2>
                <p class="mt-2 text-slate-600">Adicione links, guias e documentação útil.</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <h2 class="text-lg font-semibold text-slate-900">Configuração</h2>
                <p class="mt-2 text-slate-600">Dicas de configuração e ambiente de desenvolvimento.</p>
            </article>
        </div>
    </section>
@endsection


