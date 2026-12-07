<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CabinetController extends Controller
{
    public function index(): View
    {
        $applications = auth()->user()->applications()
            ->with(['course', 'review'])
            ->latest()
            ->get();

        return view('cabinet', compact('applications'));
    }
}
