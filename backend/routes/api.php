<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostsController;




Route::post('/register', [AuthController::class, 'Register']);
Route::post('/login', [AuthController::class, 'Login']);
Route::post('/logout', [AuthController::class, 'Logout']);

Route::get('/test/users', function () {
    $users = \App\Models\User::select('id', 'name', 'email', 'password')->get();
    return response()->json(['count' => count($users), 'users' => $users]);
});

Route::get('/admin/users', [AdminController::class, 'getAllUsers']);
Route::get('/admin/search', [AdminController::class, 'searchUser']);
Route::post('/admin/update/{id}', [AdminController::class, 'updateUser']);
Route::post('/admin/delete/{id}', [AdminController::class, 'deleteUser']);


Route::get('/user/profile', [UserController::class, 'getProfile']);
Route::post('/user/update', [UserController::class, 'updateUser']);


Route::get('/posts', [PostsController::class, 'getAllPosts']);
Route::post('/posts/add', [PostsController::class, 'addPost']);
Route::post('/posts/update/{postId}', [PostsController::class, 'updatePost']);
Route::post('/posts/delete/{postId}', [PostsController::class, 'deletePost']);
Route::get('/posts/{id}', [PostsController::class, 'getUserPosts']);
Route::get('/posts/search/{id}', [PostsController::class, 'searchUserPosts']);

