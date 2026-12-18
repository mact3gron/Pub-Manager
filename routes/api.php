<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\DrinkController;
use App\Http\Controllers\api\PackageController;
use App\Http\Controllers\api\TypeController;
use App\Http\Controllers\api\RegisterController;
use App\Http\Controllers\api\UserController;

//User
Route::post( "/register", [ RegisterController::class, "register" ]);
    //Admin
Route::get( "/users", [ UserController::class, "getUsers" ]);

// Italok
Route::get( "/drinks", [ DrinkController::class, "getDrinks" ]);
Route::get( "/drinks/{drink}", [ DrinkController::class, "getDrink" ]);
Route::post( "/drinks", [ DrinkController::class, "createDrink" ]);
Route::put( "/drinks/{drink}", [ DrinkController::class, "updateDrink" ]);
Route::delete( "/drinks/{drink}", [ DrinkController::class, "deleteDrink" ]);

// Kiszerelések
Route::get("/packages", [PackageController::class, "getPackages"]);
Route::get("/packages/{package}", [PackageController::class, "getPackage"]);
Route::post("/packages", [PackageController::class, "createPackage"]);
Route::put("/packages/{package}", [PackageController::class, "updatePackage"]);
Route::delete("/packages/{package}", [PackageController::class, "deletePackage"]);

// Típusok
Route::get("/types", [TypeController::class, "getTypes"]);
Route::get("/types/{type}", [TypeController::class, "getType"]);
Route::post("/types", [TypeController::class, "createType"]);
Route::put("/types/{type}", [TypeController::class, "updateType"]);
Route::delete("/types/{type}", [TypeController::class, "deleteType"]);



Route::get( "/truncate", [ UserController::class, "deleteUsers" ]);
