<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Liste des étudiants avec leurs messages non lus
     */
    public function index()
    {
        $etudiants = User::where('role', 'etudiant')
            ->withCount(['messagesRecus as non_lus' => function ($q) {
                $q->where('to_user_id', Auth::id())->where('lu', false);
            }])
            ->get();

        return view('admin.messages.index', compact('etudiants'));
    }

    /**
     * Conversation avec un étudiant
     */
    public function conversation(User $user)
    {
        // Marquer les messages reçus de cet étudiant comme lus
        Message::where('from_user_id', $user->id)
            ->where('to_user_id', Auth::id())
            ->where('lu', false)
            ->update(['lu' => true]);

        $messages = Message::where(function ($q) use ($user) {
            $q->where('from_user_id', Auth::id())
              ->where('to_user_id', $user->id);
        })->orWhere(function ($q) use ($user) {
            $q->where('from_user_id', $user->id)
              ->where('to_user_id', Auth::id());
        })->orderBy('created_at')->get();

        return view('admin.messages.conversation', compact('messages', 'user'));
    }

    /**
     * Envoyer un message à un étudiant
     */
    public function envoyer(Request $request, User $user)
    {
        $request->validate([
            'contenu' => 'required|string|max:1000',
        ]);

        Message::create([
            'from_user_id' => Auth::id(),
            'to_user_id'   => $user->id,
            'contenu'      => $request->contenu,
        ]);

        return back()->with('success', '✅ Message envoyé !');
    }
}