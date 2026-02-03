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
        $i = Interview::where('id',$id)->where('hr_id',auth()->id())->firstOrFail();
        $i->update(['status'=>'done','interview_done_at'=>now()]);
        return back()->with('success','Interview marked done');
    }
}

