<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use Illuminate\Http\Request;

class JobPostController extends Controller
{
    public function index()
    {
        $jobs = JobPost::where('hr_id', auth()->id())->latest()->get();
        return view('hr.jobs', compact('jobs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
        ]);

        JobPost::create([
            'hr_id' => auth()->id(),
            'status' => 'open',
            ...$data,
        ]);

        return back()->with('success', 'Job created');
    }
}
