<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class UserController extends Controller
{
    public function index()
    {
        $users = [
            ['id' => 1, 'name' => 'João', 'email' => 'joao@example.com'],
            ['id' => 2, 'name' => 'Maria', 'email' => 'maria@example.com'],
            ['id' => 3, 'name' => 'Pedro', 'email' => 'pedro@example.com'],
        ];

        return view('users.index', compact('users'));
    }

    public function show($id)
    {
        $user = ['id' => $id, 'name' => 'Utilizador ' . $id, 'email' => 'user' . $id . '@example.com'];

        return view('users.show', compact('user'));
    }
    public function allUsers()
    {
        $users = User::all();

        return view('users.all', compact('users'));
    }


    public function store(Request $request)
    {
        // (mantido simples neste projeto)
        return redirect('/users')->with('success', 'Utilizador criado com sucesso!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $user->update($data);

        return redirect('/allUsers')->with('success', 'Utilizador atualizado com sucesso!');
    }

    public function deleteView($id)
    {
        $user = User::findOrFail($id);
        return view('users.delete', compact('user'));
    }

    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect('/allUsers')->with('success', 'Utilizador apagado com sucesso!');
    }

    protected function getUsersFromDb()
    {
        $usersFromDb = DB::table('users')
        ->select ('id', 'name', 'email')
        ->get();

        dd($usersFromDb); // Exibe os dados no console do navegador para depuração
        
        return $usersFromDb;
    }
}


