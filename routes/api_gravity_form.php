<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'services/gravity-form'],function (){
    Route::get('/form/{formID}/entries',[\App\Http\Controllers\Api\VisapickGravityForm\GFGetEntriesController::class,'getFormEntries']);
    Route::get('/entries/{entryID}',[\App\Http\Controllers\Api\VisapickGravityForm\GFGetEntriesController::class, 'getEntryById']);
});
