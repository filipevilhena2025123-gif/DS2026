<?php

namespace App\Http\Controllers;

use App\Models\MundialMatch;
use App\Models\User;
use Illuminate\Http\Request;

class MundialMatchController extends Controller
{
    public function index()
    {
        $matches = MundialMatch::with('user')->latest()->get();
        return view('mundial.matches', compact('matches'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        return view('mundial.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'estimated_price' => ['required', 'numeric', 'min:0'],
            'paid_price' => ['nullable', 'numeric', 'min:0'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        MundialMatch::create([
            'name' => $data['name'],
            'estimated_price' => $data['estimated_price'],
            'paid_price' => $data['paid_price'] ?? null,
            'user_id' => $data['user_id'],
        ]);

        return redirect('/mundial/matches');
    }

    public function destroy(MundialMatch $mundialMatch)
    {
        $mundialMatch->delete();
        return redirect('/mundial/matches');
    }
}

