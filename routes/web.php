<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DiceController;
use App\Http\Controllers\rhytmController;
use App\Http\Controllers\RpsController;
use Illuminate\Support\Facades\Route;

Route::middleware("auth")->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });
    Route::resource("rhytm", rhytmController::class);
    Route::resource("rps", RpsController::class);
    Route::resource("dice", DiceController::class);
    Route::post("/rhytm/updateScore", [rhytmController::class, "updateScore"]);
    Route::get("/rhytm/score/{id}", [rhytmController::class, "scoreIndex"])->name("rhytm.score");
    Route::get("/rps/score/{id}", [rpsController::class, "scoreIndex"])->name("rps.score");
    Route::get("/dice/score/{id}", [DiceController::class, "scoreIndex"])->name("dice.score");
    Route::get("/profile", [AuthController::class, "profileIndex"])->name("profile");
    Route::put("/profile", [AuthController::class, "profileUpdate"])->name("profile.update");
});
Route::get("login", [AuthController::class, "loginView"])->name("login");
Route::post("login", [AuthController::class, "auth"])->name("login.auth");
Route::get("register", [AuthController::class, "registerView"])->name("registerView");
Route::post("register", [AuthController::class, "register"])->name("register");
Route::post("logout", [AuthController::class, "logout"])->name("logout");

