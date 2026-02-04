<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


use App\Route;


require_once 'vendor/autoload.php';





require_once 'config.php';



Route::get('/', controllerMethod: 'App\Controllers\Client\HomeController@index');

Route::get('/register', 'App\Controllers\Client\AuthController@register');
Route::post('/register/action', 'App\Controllers\Client\AuthController@registerAction');

Route::get('/login', 'App\Controllers\Client\AuthController@login');
Route::post('/login', 'App\Controllers\Client\AuthController@loginAction');

Route::get('/logout', 'App\Controllers\Client\AuthController@logout');

Route::get('/users/{id}', 'App\Controllers\Client\AuthController@edit');
Route::put('/users/{id}', 'App\Controllers\Client\AuthController@update');


Route::dispatch($_SERVER['REQUEST_URI']);
