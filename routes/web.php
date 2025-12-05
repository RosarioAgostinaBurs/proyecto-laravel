<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'home'])->name('home');

Route::get('destinos', [App\Http\Controllers\DestinosController::class, 'destinos'])->name('destinos');

Route::get('/ingresar', [App\Http\Controllers\AuthController::class, 'show'])->name('auth.login.show')->middleware('guest');
Route::post('/ingresar', [App\Http\Controllers\AuthController::class, 'process'])->name('auth.login.process')->middleware('guest');
Route::post('/cerrar-sesion', [App\Http\Controllers\AuthController::class, 'logout'])->name('auth.logout')->middleware('auth');

Route::get('blogs', [App\Http\Controllers\BlogsController::class, 'index'])->name('blogs.index');
Route::get('blogs/{id}', [App\Http\Controllers\BlogsController::class, 'show'])->name('blogs.show')->whereNumber('id');

Route::get('blogs/nuevo', [App\Http\Controllers\BlogsController::class, 'create'])->name('blogs.create')->middleware('auth')
->middleware(\App\Http\Middleware\IsAdmin::class);
Route::post('blogs/nuevo', [App\Http\Controllers\BlogsController::class, 'store'])->name('blogs.store')->middleware('auth')
->middleware(\App\Http\Middleware\IsAdmin::class);

Route::get('blogs/{id}/editar', [App\Http\Controllers\BlogsController::class, 'edit'])->name('blogs.edit')->middleware('auth')
->middleware(\App\Http\Middleware\IsAdmin::class);
Route::post('blogs/{id}/editar', [App\Http\Controllers\BlogsController::class, 'update'])->name('blogs.update')->middleware('auth')
->middleware(\App\Http\Middleware\IsAdmin::class);

Route::get('blogs/{id}/eliminar', [App\Http\Controllers\BlogsController::class, 'delete'])->name('blogs.delete')->middleware('auth')
->middleware(\App\Http\Middleware\IsAdmin::class);
Route::post('blogs/{id}/eliminar', [App\Http\Controllers\BlogsController::class, 'destroy'])->name('blogs.destroy')->middleware('auth')
->middleware(\App\Http\Middleware\IsAdmin::class);

Route::get('usuarios', [App\Http\Controllers\UsersController::class, 'index'])->name('users.index')->middleware('auth')
->middleware(\App\Http\Middleware\IsAdmin::class);
Route::get('usuarios/{id}', [App\Http\Controllers\UsersController::class, 'show'])->name('users.show')->whereNumber('id')->middleware('auth')
->middleware(\App\Http\Middleware\IsAdmin::class);

Route::get('/registrarse', [App\Http\Controllers\RegisterController::class, 'show'])->name('auth.register.show')->middleware('guest');
Route::post('/registrarse', [App\Http\Controllers\RegisterController::class, 'process'])->name('auth.register.process')->middleware('guest');