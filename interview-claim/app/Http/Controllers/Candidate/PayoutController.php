<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\PayoutRequest;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'amount' => 'required|integer|min:1',
            'upi_id' => 'nullable|string|max:100',
        ]);

        $userId = auth()->id();

        $balance = (int) WalletTransaction::where('user_id', $userId)
            ->where('status', 'approved')
            ->sum('amount');

        if ($data['amount'] > $balance) {
            return back()->withErrors(['amount' => 'Insufficient wallet balance']);
        }

        // Create payout request
        PayoutRequest::create([
            'user_id' => $userId,
            'amount' => $data['amount'],
            'method' => 'upi',
            'upi_id' => $data['upi_id'] ?? null,
            'status' => 'pending',
        ]);

        // Hold the amount by creating a pending debit (so double spend na ho)
        WalletTransaction::create([
            'user_id' => $userId,
            'amount' => -1 * $data['amount'],
            'status' => 'pending',
            'reason' => 'payout',
            'reference_type' => 'payout_request',
            'reference_id' => 0,
            'note' => 'Payout requested (pending)',
        ]);

        return back()->with('success', 'Payout request submitted');
    }
}
