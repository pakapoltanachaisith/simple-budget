<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $budgets = $request
            ->user()
            ->budgets()
            ->latest()
            ->get();

        return view('budget.index', compact('budgets'));
    }
}
