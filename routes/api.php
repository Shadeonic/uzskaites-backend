<?php
// ceļi līdz kontrollieriem
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HistoryController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1'); // login, der visiem, bet limits  throttle:5,1 <--- vai šis cilvēks ir mēģinājis pieslēgties vairākas reizes

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum'); // der tikai loginotajiem

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Loģika
// Board -> get visu vai 1, post 1, patch (edit) 1:
Route::get('/board', [BoardController::class, 'findAll'])->middleware('auth:sanctum'); 

Route::get('/board/{ticket}', [BoardController::class, 'findOne'])->middleware('auth:sanctum'); 
// veido
Route::post('/board', [BoardController::class, 'createTicket'])->middleware('auth:sanctum');
// edito un patcho
Route::patch('/board/{ticket}', [BoardController::class, 'editTicket'])->middleware('auth:sanctum');

// Comments -> get + post par ticket
Route::get('/board/{ticket}/comments', [CommentController::class, 'findComments'])->middleware('auth:sanctum');

Route::post('/board/{ticket}/comments', [CommentController::class, 'createComments'])->middleware('auth:sanctum');

// History
Route::get('/board/{ticket}/history', [HistoryController::class, 'searchAll'])->middleware('auth:sanctum');