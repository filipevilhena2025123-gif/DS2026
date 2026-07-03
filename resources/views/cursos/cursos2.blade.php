@extends('layouts.fo')

@section('title', 'Cursos')

@php
    $nome = request('nome') ?? "Utilizador"; // nome vem da querystring ?nome=
    $Istec_Cursos = [
        'ciberseguranca' => [
            'title' => 'Cibersegurança',
            'desc' => 'Aprenda boas práticas, análise de riscos e proteção de sistemas.',
            'tag' => 'Segurança',
            'accent' => 'from-sky-50 to-white',
        ],
        'programacao' => [
            'title' => 'Programação',
            'desc' => 'Fundamentos e projetos para evoluir do básico ao profissional.',
            'tag' => 'Dev',
            'accent' => 'from-indigo-50 to-white',
        ],
        'design' => [
            'title' => 'Design',
            'desc' => 'UI/UX, princípios visuais e criação de interfaces modernas.',
            'tag' => 'Criatividade',
            'accent' => 'from-pink-50 to-white',
        ],
        'marketing' => [
            'title' => 'Marketing',
            'desc' => 'Estratégia, conteúdo e crescimento com clareza e métricas.',
            'tag' => 'Crescimento',
            'accent' => 'from-emerald-50 to-white',
        ],
    ];
@endphp

@section('content')

    <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white px-6 py-10 shadow-sm">
        <div class="flex items-center justify-end">
            <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 shadow-sm">
                <label for="nome" class="text-sm font-semibold text-slate-700">Nome</label>
                <input id="nome" name="nome" type="text" value="{{ $nome }}" class="w-40 rounded-lg border border-slate-200 px-3 py-1 text-sm shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900/10" />
                <button type="button" onclick="window.location.href='?nome=' + encodeURIComponent(document.getElementById('nome').value)" class="rounded-lg bg-slate-900 px-3 py-1.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">Escolher</button>
            </div>
        </div>

        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">

                <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                    <span class="h-2 w-2 rounded-full bg-indigo-600"></span>
                    Catálogo de Cursos
                </div>

                <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                    Olá, {{ $nome }} 👋
                </h1>
                <p class="mt-3 text-slate-600">
                    Bem-vindo(a) aos nossos cursos. Escolha um caminho e avance no seu ritmo.
                </p>

                @if(strtolower($nome) === 'sofia')
                    <p class="mt-2 text-sm font-semibold text-emerald-700">Olá, Sofia! Bem-vinda aos nossos cursos.</p>
                @else
                    <p class="mt-2 text-sm font-semibold text-slate-600">Olá, {{ $nome }}! Explore os cursos disponíveis.</p>
                @endif

                <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="/teste" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900/30">
                        Ver destaque
                    </a>
                    <a href="/sobre" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-900/10">
                        Conhecer o projeto
                    </a>
                </div>
            </div>

            <div class="flex-1 lg:max-w-md">
                <img src="{{ asset('images/chicogay.jpeg') }}" alt="Cursos" class="h-56 w-full rounded-2xl object-cover shadow-sm ring-1 ring-slate-200 lg:h-64" />
            </div>
        </div>
    </section>

    <section class="mt-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Lista de Cursos</h2>
                <p class="mt-1 text-sm text-slate-600">Clique para ver detalhes.</p>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
@foreach($Istec_Cursos as $slug => $curso)
                <a href="/cursos/{{ $slug }}" class="group relative rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500/30">


                    <div class="absolute inset-x-0 top-0 h-1.5 rounded-t-2xl bg-black opacity-90"></div>




                    <div class="relative">
                        <div class="inline-flex items-center rounded-full bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-700">
                            {{ $curso['tag'] }}
                        </div>
                        <h3 class="mt-3 text-lg font-bold text-slate-900">{{ $curso['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $curso['desc'] }}</p>

                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-sm font-semibold text-slate-900 transition group-hover:text-indigo-700">Ver detalhes</span>
                            <span class="rounded-full bg-slate-100 p-2 text-slate-700 transition group-hover:bg-indigo-50 group-hover:text-indigo-700">→</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection

