<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // អាចផ្ញើទិន្នន័យទៅ view បន្ថែមក៏បាន
        return view('dashboard');
    }

    public function store(Request $request)
    {
        // validate data
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status'      => 'required|in:active,inactive',
        ]);

        // នៅទីនេះ អ្នកអាច save ទៅ database (model) របស់អ្នក
        // Example:
        // MyModel::create($validated);

        return back()->with('success', 'Form saved successfully!');
    }
}
