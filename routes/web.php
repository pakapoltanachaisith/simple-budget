<?php

use App\Http\Controllers\BudgetController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/', function (Request $request) {
        return redirect()->route('budgets.index');
    });

    Route::resource('budgets', BudgetController::class)->only(['index']);
});

require_once 'auth.php';