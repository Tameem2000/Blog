<?php

use App\Http\Controllers\Postcontroller;
use App\Models\Post;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    $posts = [];
    if (auth()->check()) {
        $posts = auth()->user()->usersPosts()->latest()->get();
        //$posts = Post::where('user_id', auth()->id())->get() ;
    }
    return view('First', ['posts' => $posts]);
});

Route::post('/register', [UserController::class, 'register']);
Route::post('/logout', [UserController::class, 'logout']);
Route::post('/login', [UserController::class, 'login']);

Route::post('create-post', [Postcontroller::class, 'createPost']);
Route::get('/edit-post/{post}', [Postcontroller::class, 'showEditScreen']);
Route::get('/show/{post}', [Postcontroller::class, 'show']);
Route::put('/edit-post/{post}', [Postcontroller::class, 'editScreen']);
Route::delete('/delete-post/{post}', [Postcontroller::class, 'deletePost']);
