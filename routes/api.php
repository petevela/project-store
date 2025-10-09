<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//probando endpoint
Route::get('/public', function(){
    return response()->json(['message'=>'hola']);
})->middleware('api.key');

Route::middleware('api.key')->group(function(){

    //agregar un prefijo
    Route::prefix('v1/user')->group(function(){
        //nuevo usuario
        Route::post('/signin', function(){
            return response()->json(['message'=>'Create new user']);

        });

        //login usuario
         Route::post('/login', function(){
            return response()->json(['message'=>'Create new user']);

        });

    });

});
