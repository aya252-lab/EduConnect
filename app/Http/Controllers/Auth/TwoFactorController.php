<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\TwoFactorCodeMail;

class TwoFactorController extends Controller
{
    // Afficher la page de vérification
    public function show()
    {
        return view('auth.two-factor');
    }

    // Envoyer le code OTP par email
    public function send()
    {
        $user = Auth::user();

        $code = rand(100000, 999999);

        $user->update([
            'two_factor_code'       => $code,
            'two_factor_expires_at' => now()->addMinutes(10),
            'two_factor_verified'   => false,
        ]);

        Mail::to($user->email)->send(new TwoFactorCodeMail($code));

        return redirect()->route('2fa.show')
                         ->with('info', 'Un code de vérification a été envoyé à ' . $user->email);
    }

    // Vérifier le code OTP
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $user = Auth::user();

        if ($request->code != $user->two_factor_code) {
            return back()->withErrors(['code' => 'Code incorrect. Veuillez réessayer.']);
        }

        if (now()->gt($user->two_factor_expires_at)) {
            return back()->withErrors(['code' => 'Le code a expiré. Veuillez en demander un nouveau.']);
        }

        $user->update([
            'two_factor_verified'   => true,
            'two_factor_code'       => null,
            'two_factor_expires_at' => null,
        ]);

        return redirect()->intended(route('dashboard'));
    }

    // Renvoyer un nouveau code
    public function resend()
    {
        return $this->send();
    }
}
