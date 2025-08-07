<?php

use App\Http\Controllers\TestController;

// VULNERABLE: Missing CSRF protection
Route::post("/search", [TestController::class, "search"]);
Route::post("/upload", [TestController::class, "upload"]);
Route::get("/admin", [TestController::class, "admin"]);
