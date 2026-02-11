<?php

use App\Http\Controllers\logicController;
use Illuminate\Support\Facades\Route;

Route::get('/{a}/{b}',function($a,$b){
    return $a+$b;
})->whereNumber('a','b');

Route::get('/logicTest',[logicController::class,'test']);