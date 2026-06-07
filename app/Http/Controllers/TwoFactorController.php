<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorController extends Controller
{
    /**
     * Afficher le formulaire de vérification
     */
    public function show()
    {
        if (!session('2fa_user_id')) {
            return redirect()->route('login');
        }
        return view('auth.two-factor');
    }

    /**
     * Vérifier le code saisi
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $userId = session('2fa_user_id');
        $user = User::findOrFail($userId);

        if (!$user->validTwoFactorCode($request->code)) {
            return back()->withErrors([
                'code' => 'Code invalide ou expiré. Veuillez réessayer.',
            ]);
        }

        $user->resetTwoFactorCode();
        Auth::login($user);
        session()->forget('2fa_user_id');

        return redirect()->route('admin.dashboard');
    }

    /**
     * Renvoyer un nouveau code
     */
    public function resend()
    {
        $userId = session('2fa_user_id');
        $user = User::findOrFail($userId);
        $user->generateTwoFactorCode();

        return back()->with('success', 'Un nouveau code a été envoyé à votre email.');
    }
}