<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'services/didar'],function (){
    Route::post('/check',[\App\Http\Controllers\Api\Didar\DidarController::class,'check']);
    Route::post('/activity',[\App\Http\Controllers\Api\Didar\DidarActivityController::class,'store']);
    Route::post('/contact',[\App\Http\Controllers\Api\Didar\DidarContactController::class,'store']);

    Route::get('/entries/{entryID}',[\App\Http\Controllers\Api\VisapickGravityForm\GFGetEntriesController::class, 'show']);
});
