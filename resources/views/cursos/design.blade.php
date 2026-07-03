@extends('layouts.fo')

@section('title', 'Design')

@section('content')
    <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white px-6 py-10 shadow-sm">
        <div class="absolute -right-24 -top-24 h-64 w-64 rounded-full bg-pink-100 blur-3xl" aria-hidden="true"></div>
        <div class="max-w-3xl relative">
            <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-pink-50 px-3 py-1 text-xs font-semibold text-slate-700">
                UI/UX & Visual
            </div>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Design</h1>
            <p class="mt-3 text-slate-600">
                Curso com fundamentos para criar interfaces bonitas, consistentes e centradas no usuário.
            </p>

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-base font-semibold text-slate-900">O que você vai aprender</h2>
                    <ul class="mt-2 space-y-2 text-sm text-slate-600">
                        <li>• Princípios visuais</li>
                        <li>• UI e tipografia</li>
                        <li>• Boas práticas de layout</li>
                    </ul>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-base font-semibold text-slate-900">Entrega</h2>
                    <p class="mt-2 text-sm text-slate-600">Um conjunto de telas com estética e hierarquia mais claras.</p>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="/cursos" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900/30">
                    Voltar aos cursos
                </a>
                <a href="/cursos/marketing" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                    Ver Marketing
                </a>
            </div>

        </div>
    </section>
@endsection

