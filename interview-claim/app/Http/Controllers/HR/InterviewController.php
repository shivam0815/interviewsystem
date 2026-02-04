<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Interview;
use App\Models\JobPost;
use App\Models\ClaimLink;
use Illuminate\Http\Request;
use App\Models\WalletTransaction;

class InterviewController extends Controller
{
    public function index()
    {
        $jobs = JobPost::where('hr_id', auth()->id())->get();
        $interviews = Interview::where('hr_id', auth()->id())
            ->with('jobPost','claimLink')->latest()->get();
        return view('hr.interviews', compact('jobs','interviews'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'job_post_id'      => 'required|exists:job_posts,id',
        'candidate_name'   => 'required|string|max:255',
        'candidate_email'  => 'required|email|max:255',   // ✅ REQUIRED
        'candidate_phone'  => 'nullable|string|max:30',
        'schedule_at'      => 'required|date',
        'mode'             => 'required|in:online,offline',
        'meeting_link'     => 'nullable|string|max:1000',
        'address'          => 'nullable|string|max:1000',
    ]);

    abort_unless(
        JobPost::where('id', $data['job_post_id'])->where('hr_id', auth()->id())->exists(),
        403
    );

    // ✅ Normalize email (important for matching later)
    $data['candidate_email'] = strtolower(trim($data['candidate_email']));

    $interview = Interview::create([
        'hr_id'   => auth()->id(),
        'status'  => 'scheduled',
        ...$data,
    ]);

    $raw = bin2hex(random_bytes(32));

    ClaimLink::create([
        'interview_id' => $interview->id,
        'token_hash'   => hash('sha256', $raw),
        'expires_at'   => now()->addDays(7),
    ]);

    return back()->with('success', 'Claim link: ' . url('/claim/' . $raw));
}


   public function markDone($id)
{
    $i = Interview::where('id', $id)
        ->where('hr_id', auth()->id())
        ->firstOrFail();

    abort_if(!$i->candidate_user_id, 422, 'Interview not claimed by any candidate.');

    $i->update([
        'status' => 'done',
        'interview_done_at' => now(),
    ]);

    // ✅ prevent double credit if HR clicks twice
    $exists = WalletTransaction::where('user_id', $i->candidate_user_id)
        ->where('status', 'approved')
        ->where('reason', 'interview_done_bonus')
        ->where('reference_type', Interview::class)
        ->where('reference_id', $i->id)
        ->exists();

    if (!$exists) {
    try {
        $txn = WalletTransaction::create([
            'user_id' => $i->candidate_user_id,
            'amount' => 500,
            'status' => 'approved',
            'reason' => 'interview_done_bonus',
            'reference_type' => \App\Models\Interview::class,
            'reference_id' => $i->id,
            'note' => 'Interview marked done by HR. Bonus ₹500.',
        ]);

        \Log::info('WALLET TXN CREATED', [
            'txn_id' => $txn->id,
            'user_id' => $txn->user_id,
            'amount' => $txn->amount,
        ]);
    } catch (\Throwable $e) {
        \Log::error('WALLET TXN FAILED', [
            'msg' => $e->getMessage(),
        ]);
        throw $e; // local dev me error screen dikhni chahiye
    }
}


    return back()->with('success', 'Interview marked done. ₹500 credited (if not already).');
}


public function markJoined($id)
{
    $i = Interview::where('id', $id)
        ->where('hr_id', auth()->id())
        ->firstOrFail();

    abort_if(!$i->candidate_user_id, 422, 'Interview not claimed.');

    // update interview status
    $i->update([
        'status' => 'joined',
        'joined_at' => now(),
    ]);

    // prevent duplicate schedule
    $exists = WalletTransaction::where('user_id', $i->candidate_user_id)
        ->where('reason', 'joining_bonus')
        ->where('reference_type', Interview::class)
        ->where('reference_id', $i->id)
        ->exists();

    if (!$exists) {
        WalletTransaction::create([
            'user_id' => $i->candidate_user_id,
            'amount' => 2000,
            'status' => 'pending',          // important
            'reason' => 'joining_bonus',
            'reference_type' => Interview::class,
            'reference_id' => $i->id,
            'note' => 'Joining bonus. Will be credited after 7 days.',
            'available_at' => now()->addDays(7),
            'processed_at' => null,
        ]);
    }

    return back()->with('success', 'Joined marked. ₹2000 will be credited after 7 days.');
}




}

