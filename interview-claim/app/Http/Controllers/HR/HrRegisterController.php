<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class HrRegisterController extends Controller
{
    public function create(): View
    {
        return view('hr.register');
    }

    public function store(Request $request): RedirectResponse
    {

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

       $user = User::create([
    'name' => $request->name,
    'phone' => $request->phone,
    'email' => $request->email,
    'password' => Hash::make($request->password),

    'role' => 'hr',
    'status' => 'pending', // ✅ change here
]);


        event(new Registered($user));

// ✅ approval pending => auto login mat karao
return redirect('/login')->with('success', 'HR account created. Admin approval pending.');

    }
}
