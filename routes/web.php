<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\taskManager;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name("home");

Route::get('/login',[AuthController::class,'login'])->name("login");

Route::get('/logout',[AuthController::class,'logout'])->name("logout");


Route::post('/login',[AuthController::class,'loginPost'])
->name("login.post");

Route::get('/register',[AuthController::class,'register'])->name("register");


Route::post('/register',[AuthController::class,'registerPost'])
->name("register.post");

Route::get('/services', function () {
    return view('services');
})->name('services');



Route::middleware("auth")->group(function(){

      

   Route::get('/',[taskManager::class,'taskList'])->name("home");
 
   Route::get('/task/add',[taskManager::class,'addTask'])->name("addTask");

   Route::post('/task/add',[taskManager::class,'addTaskPost'])->name("addTask.post");

    Route::get('/task/status/{id}',[taskManager::class,'updateTaskStatus'])->name("task.update");

    Route::get('/task/delete/{id}',[taskManager::class,'deleteTask'])->name("task.delete");


});