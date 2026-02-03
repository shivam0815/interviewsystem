<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class HrApprovalController extends Controller
{
    public function index()
    {
        $pending  = User::where('role', 'hr')->where('status', 'pending')->latest()->get();
        $approved = User::where('role', 'hr')->where('status', 'approved')->latest()->limit(50)->get();

        return view('admin.hr', compact('pending','approved'));
    }

    public function approve($id)
    {
        $hr = User::findOrFail($id);

        $hr->update([
            'status' => 'approved',
        ]);

        return back()->with('success', 'HR approved');
    }

    public function reject(Request $request, $id)
    {
        $hr = User::findOrFail($id);

        $hr->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'HR rejected');
    }
}
