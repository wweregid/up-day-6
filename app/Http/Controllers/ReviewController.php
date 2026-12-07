<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Application $application): RedirectResponse
    {
        abort_unless($application->user_id === $request->user()->id, 403);

        if ($application->review()->exists()) {
            return redirect()->route('cabinet');
        }

        $data = $request->validate([
            'text' => ['required', 'string', 'max:2000'],
        ], [
            'text.required' => 'Введите текст отзыва.',
            'text.max' => 'Отзыв не должен превышать 2000 символов.',
        ]);

        $application->review()->create([
            'user_id' => $request->user()->id,
            'text' => $data['text'],
        ]);

        return redirect()->route('cabinet');
    }
}
