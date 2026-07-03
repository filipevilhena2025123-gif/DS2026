<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TasksDemoSeeder extends Seeder
{
    public function run(): void
    {
        Task::truncate();

        Task::create([
            'name' => 'Tarefa 1',
            'description' => 'Descrição da tarefa 1',
'due_date' => now()->addDays(7),
            'status' => true,
            'responsible' => 'João',
        ]);

        Task::create([
            'name' => 'Tarefa 2',
            'description' => 'Descrição da tarefa 2',
            'due_date' => now()->addDays(3),
            'status' => false,
        ]);

        Task::create([
            'name' => 'Tarefa 3',
            'description' => 'Descrição da tarefa 3',
            'due_date' => now()->addDays(14),
            'status' => true,
        ]);
    }
}

