<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'stats' => [
                'total'      => $request->user()->candidatures()->count(),
                'en_attente' => $request->user()->candidatures()->where('statut', 'en_attente')->count(),
                'acceptee'   => $request->user()->candidatures()->where('statut', 'acceptee')->count(),
                'refusee'    => $request->user()->candidatures()->where('statut', 'refusee')->count(),
            ],
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'prenom'           => 'required|string|max:255',
            'nom'              => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email,' . Auth::id(),
            'telephone'        => 'nullable|string|max:20',
            'niveau_etudes'    => 'nullable|string|max:255',
            'domaine_souhaite' => 'nullable|string|max:255',
            'photo'            => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = $request->user();

        // ✅ Gestion photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $user->photo = $request->file('photo')->store('photos', 'public');
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->prenom           = $request->prenom;
        $user->nom              = $request->nom;
        $user->email            = $request->email;
        $user->telephone        = $request->telephone;
        $user->niveau_etudes    = $request->niveau_etudes;
        $user->domaine_souhaite = $request->domaine_souhaite;
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Supprimer la photo si elle existe
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}