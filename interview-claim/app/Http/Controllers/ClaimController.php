<?php

namespace App\Http\Controllers;

use App\Models\ClaimLink;
use App\Models\Interview;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    private function normEmail(?string $v): string
    {
        return strtolower(trim((string) $v));
    }

    public function gate($token)
    {
        $claim = ClaimLink::where('token_hash', hash('sha256', $token))
            ->with('interview')
            ->first();

        if (!$claim) abort(404);

        if ($claim->expires_at && now()->gt($claim->expires_at)) abort(410);

        // guest -> login, then return to claim.show
        if (!auth()->check()) {
    $request = request(); // optional
    session(['url.intended' => route('claim.gate', ['token' => $token])]);
    return redirect()->route('login');
}


        // ✅ EMAIL LOCK CHECK
        $userEmail = $this->normEmail(auth()->user()->email);
        $candidateEmail = $this->normEmail($claim->interview->candidate_email ?? '');

        abort_if($candidateEmail === '', 403, 'Candidate email not set for this interview.');
        abort_if($userEmail !== $candidateEmail, 403, 'This interview is not assigned to your email.');

return redirect()->route('claim.show', ['token' => $token]);
    }

    public function show($token)
    {
        $claim = ClaimLink::where('token_hash', hash('sha256', $token))
            ->with('interview.jobPost')
            ->firstOrFail();

        abort_if($claim->expires_at && now()->gt($claim->expires_at), 410);

        // ✅ EMAIL LOCK CHECK (double safety)
        $userEmail = $this->normEmail(auth()->user()->email);
        $candidateEmail = $this->normEmail($claim->interview->candidate_email ?? '');

        abort_if($candidateEmail === '', 403, 'Candidate email not set for this interview.');
        abort_if($userEmail !== $candidateEmail, 403, 'This interview is not assigned to your email.');

        return view('claim.show', compact('claim'));
    }

    public function attach(Request $request, $token)
    {
        $claim = ClaimLink::where('token_hash', hash('sha256', $token))
            ->with('interview')
            ->firstOrFail();

        abort_if($claim->expires_at && now()->gt($claim->expires_at), 410);

        $i = $claim->interview;

        // ✅ EMAIL LOCK CHECK
        $userEmail = $this->normEmail(auth()->user()->email);
        $candidateEmail = $this->normEmail($i->candidate_email ?? '');

        abort_if($candidateEmail === '', 403, 'Candidate email not set for this interview.');
        abort_if($userEmail !== $candidateEmail, 403, 'This interview is not assigned to your email.');

        // ✅ Already claimed by someone else
        if ($i->candidate_user_id && $i->candidate_user_id !== auth()->id()) {
            abort(403, 'Interview already claimed by another candidate.');
        }

        if (!$i->candidate_user_id) {
            $i->update([
                'candidate_user_id' => auth()->id(),
                'status' => 'claimed',
            ]);
            $claim->update(['used_at' => now()]);
        }

        // ✅ After attach, go to candidate dashboard so interview shows immediately
        return redirect()->route('candidate.dashboard')
            ->with('success', 'Interview attached to your account.');
    }

    public function present($id)
    {
        $i = Interview::where('id', $id)
            ->where('candidate_user_id', auth()->id())
            ->firstOrFail();

        $i->update([
            'status' => 'present_confirmed',
            'candidate_confirmed_at' => now(),
        ]);

        return back()->with('success', 'Presence confirmed');
    }
}
