<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;


Route::get('/', function(){
    return redirect()->route('edufun.home');
});


Route::prefix('/EduFun')->name('edufun.')->group(function(){

    Route::get('/HomePage', [MainController::class, 'displayArticleToHome'])->name('home');

    Route::get('/AboutUs', [MainController::class, 'aboutus'])->name('aboutUsPage');

    Route::get('/Category/{category}', [MainController::class, 'displayArticleToCategory'])->name('category');

    Route::get('/readMorePage/{id}', [MainController::class, 'detailPage'])->name('detailpage');

    Route::get('/Writers', [MainController::class, 'writers'])->name('writersPage');

    Route::get('/WriterDetail/{id}', [MainController::class, 'writerdetail'])->name('writerdetail');

});