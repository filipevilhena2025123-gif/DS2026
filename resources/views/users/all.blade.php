@extends('layouts.fo')

@section('title', 'Todos os Utilizadores')

@section('content')
    <h1>Todos os Utilizadores</h1>

    <div style="margin-bottom:12px;">
        <button type="button" style="cursor:pointer;padding:8px 12px;" onclick="openCentered('/users/create', 'usersCreate', 700, 600)">Adicionar</button>
    </div>

    <script>

        function openCentered(url, windowName, w = 700, h = 600) {
            const dualScreenLeft = window.screenLeft !== undefined ? window.screenLeft : screen.left;
            const dualScreenTop = window.screenTop !== undefined ? window.screenTop : screen.top;

            const width = window.innerWidth ? window.innerWidth : document.documentElement.clientWidth;
            const height = window.innerHeight ? window.innerHeight : document.documentElement.clientHeight;

            const left = width / 2 - w / 2 + dualScreenLeft;
            const top = height / 2 - h / 2 + dualScreenTop;

            const features = `scrollbars=yes,resizable=yes,width=${w},height=${h},top=${top},left=${left}`;
            // Reutiliza a mesma janela (sem criar “novo separador”/nova página sempre)
            return window.open(url, windowName, features);
        }
    </script>

    @if($users->count() > 0)
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <button type="button"
                                    style="cursor:pointer;padding:6px 10px;"
                                    onclick="window.location.href='/users/{{ $user->id }}/edit'">Editar</button>

                            <button type="button"
                                    style="cursor:pointer;padding:6px 10px;background:#d9534f;color:#fff;border:none;"
                                    onclick="window.location.href='/users/{{ $user->id }}/delete'">Delete</button>


                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Nenhum utilizador encontrado.</p>
    @endif
@endsection


