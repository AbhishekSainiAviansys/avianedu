<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function notice() { return view('auth.verify-email'); }

    public function verify(Request $request, $id, $hash)
    {
        $user = $request->user();
        abort_unless((int) $user->getKey() === (int) $id && hash_equals((string) $hash, sha1($user->getEmailForVerification())), 403);

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        return redirect()->route('home')->with('success', 'Email verified successfully.');
    }

    public function resend(Request $request)
    {
        if (!$request->user()->hasVerifiedEmail()) {
            $request->user()->sendEmailVerificationNotification();
        }

        return back()->with('status', 'A verification link has been sent.');
    }
}
