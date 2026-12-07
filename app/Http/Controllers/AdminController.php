<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $applications = Application::with(['user', 'course'])->latest()->get();

        return view('admin.index', compact('applications'));
    }

    public function updateStatus(Request $request, Application $application): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([Application::STATUS_IN_PROGRESS, Application::STATUS_DONE])],
        ]);

        $application->update($data);

        return redirect()->route('admin.index');
    }
}
