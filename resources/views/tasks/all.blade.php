@extends('layouts.fo')

@section('title', 'Tasks')

@section('content')
    <h1>Tasks</h1>

    <div style="margin:12px 0;">
        <button
            type="button"
            onclick="openCentered('/tasks/create', 'tasksCreate', 800, 650)"
            style="cursor:pointer;padding:10px 14px;"
        >
            Adicionar
        </button>
    </div>

    @if($tasks->count() > 0)
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Due date</th>
                    <th>Status</th>
                    <th>Responsável</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                    <tr>
                        <td>{{ $task->id }}</td>
                        <td>{{ $task->name }}</td>
                        <td>{{ $task->description }}</td>
                        <td>{{ $task->due_date }}</td>
                        <td>{{ $task->status ? 'Concluída' : 'Pendente' }}</td>
                        <td>{{ $task->responsible ?? '—' }}</td>
                        <td>
                            <button
                                type="button"
                                onclick="window.location.href='/tasks/{{ $task->id }}/edit'"
                                style="cursor:pointer;padding:6px 10px;"
                            >
                                Editar
                            </button>

                            <button
                                type="button"
                                onclick="window.location.href='/tasks/{{ $task->id }}/delete'"
                                style="cursor:pointer;padding:6px 10px; margin-left:6px;"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    @else
        <p>Nenhuma task encontrada.</p>
    @endif

    <script>
        function openCentered(url, windowName, w = 800, h = 650) {
            const left = (screen.width - w) / 2;
            const top = (screen.height - h) / 2;
            return window.open(
                url,
                windowName,
                `width=${w},height=${h},left=${left},top=${top},resizable=yes,scrollbars=yes`
            );
        }
    </script>
@endsection



