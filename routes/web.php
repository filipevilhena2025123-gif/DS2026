<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UtilController;
use App\Http\Controllers\MundialMatchController;

Route::Get('/teste', function () {
    return view('cursos.cursos2');
});

Route::get('/cursos', fn () => view('cursos.cursos2'));




Route::get('/', function () {
    return view('cursos/home');
});

Route::get('/cursos/ciberseguranca', fn () => view('cursos.ciberseguranca'));
Route::get('/cursos/programacao', fn () => view('cursos.programacao'));
Route::get('/cursos/design', fn () => view('cursos.design'));
Route::get('/cursos/marketing', fn () => view('cursos.marketing'));


Route::get('/sobre', function () {
    return view('sobre');
});

Route::get('/users', [UserController::class, 'allUsers']);
Route::get('/users/{id}', [UserController::class, 'show']);

Route::get('/users/create', [UserController::class, 'create']);
Route::post('/users', [UserController::class, 'store']);

Route::get('/users/{id}/edit', [UserController::class, 'edit']);
Route::post('/users/{id}', [UserController::class, 'update']);

Route::get('/users/{id}/delete', [UserController::class, 'deleteView']);
Route::post('/users/{user}/delete', [UserController::class, 'destroy']);

Route::get('/tasks', [TaskController::class, 'index']);
Route::get('/tasks/create', [TaskController::class, 'create']);
Route::post('/tasks', [TaskController::class, 'store']);

Route::get('/mundial/matches', [MundialMatchController::class, 'index']);
Route::get('/mundial/matches/create', [MundialMatchController::class, 'create']);
Route::post('/mundial/matches', [MundialMatchController::class, 'store']);
Route::delete('/mundial/matches/{mundialMatch}', [MundialMatchController::class, 'destroy']);

