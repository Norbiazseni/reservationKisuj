<?php

use App\Http\Controllers\Api\ReservationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/reservations', [ReservationController::class, 'index']); //Összes foglalás
Route::get('/reservations/{id}', [ReservationController::class, 'show']); //Egy foglalás 
Route::post('/reservations', [ReservationController::class, 'store']); //Új foglalás létrehozása
Route::put('/reservations/{id}', [ReservationController::class, 'update']); //Foglalás minden mező frissítése 
Route::patch('/reservations/{id}', [ReservationController::class, 'update']); //Egy foglalás néhány frissítése
Route::delete('/reservations/{id}', [ReservationController::class, 'destroy']); //Foglalás törlése

Route::get('/hello', function (Request $request) {
    return response()->json(['message'=>'Hello API']);
});


/*
controller fuggvenyek megirasa(index, show, store, update, destroy)
api vegpontok definiacioja

api dokumentacio
*/