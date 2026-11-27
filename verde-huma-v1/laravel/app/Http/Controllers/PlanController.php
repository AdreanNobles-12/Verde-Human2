<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        $planes = Plan::query()
            ->with('tipoPlan')
            ->where('disponibilidad', true)
            ->orderBy('codigo_plan')
            ->get();

        return view('planes.index', compact('planes'));
    }
}
