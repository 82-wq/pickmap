<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Main\FileController;

Route::group(['prefix' => 'filemanager', 'middleware' => ['web', 'auth']], function (){
	Route::get('/', function (){
		return view('panel.filemanager.index');
	})->middleware(["permission:filemanager.show"]);

	Route::get('/{url}', function ($url){
		$extension = strtolower(substr(strrchr($url, '.'), 1));
		return view('panel.filemanager.show',['url'=>$url,'extension'=>$extension]);
	})->where('url', '.*')->middleware(["permission:filemanager.show"]);;
});


//Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth',"permission:filemanager.show"]], function (){
//	\UniSharp\LaravelFilemanager\Lfm::routes();
//});


Route::macro('resourceUs', function ($uri, $controller) {
    Route::get("{$uri}/list", "{$controller}@listJson")->name("{$uri}.list");
    Route::get("{$uri}/info", "{$controller}@infoJson")->name("{$uri}.info");
    Route::get("{$uri}/report", "{$controller}@report")->name("{$uri}.report");
    Route::get("{$uri}/datatable", "{$controller}@datatable")->name("{$uri}.datatable");
    Route::resource($uri, $controller);
});

Route::get('/cc', function (){
	Artisan::call('cache:clear');
	Artisan::call('config:clear');
	Artisan::call('view:clear');
	Artisan::call('route:clear');

//	Artisan::call('config:cache');
	return abort(403);
});
