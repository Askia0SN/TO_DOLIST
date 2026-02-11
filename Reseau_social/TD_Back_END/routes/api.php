<?php

use App\Http\Controllers\Post_controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Http\Controllers\Usercontroller;
Route::post('/auth/signup',[UserController::class,'signup']);
Route::post('/auth/login',[UserController::class,'signin']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get ('test',function(){
    echo 'test';
}
);

Route::get('/posts',[Post_controller::class,'index'] );
Route::group(['middleware'=>'auth:sanctum'],function(){
    Route::post('/posts',[Post_controller::class,'poster'] );
    Route::post('/posts/{post_id}/likes',[Post_controller::class,'Likes'] );
    Route::post('/posts/{post_id}/comments',[Post_controller::class,'comments']);
    Route::get('/posts/{post_id}/comments',[Post_controller::class,'GetComments']);
    Route::get('/search',[Post_controller::class,'searchPosts']);
});
