<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\WalletTransaction;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $interviews = Interview::where('candidate_user_id', $userId)
            ->with('jobPost')
            ->latest()
            ->get();

        $balance = (int) WalletTransaction::where('user_id', $userId)
            ->where('status', 'approved')
            ->sum('amount');

        $txns = WalletTransaction::where('user_id', $userId)
            ->latest()
            ->limit(25)
            ->get();

        return view('candidate.dashboard', compact('interviews','balance','txns'));
    }
}
