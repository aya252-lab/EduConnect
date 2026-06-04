<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
   public function index()
{
    $admin = User::where('is_admin', true)->first();

    // ✅ Protection si admin n'existe pas encore
    if (!$admin) {
        $messages = collect();
        return view('messages.index', compact('messages'));
    }

    $adminId = $admin->id;

    $messages = Message::where(function($q) use ($adminId) {
                    $q->where('from_user_id', auth()->id())
                      ->where('to_user_id', $adminId);
                })->orWhere(function($q) use ($adminId) {
                    $q->where('from_user_id', $adminId)
                      ->where('to_user_id', auth()->id());
                })
                ->orderBy('created_at', 'asc')
                ->get();

    return view('messages.index', compact('messages'));
}

    public function conversation(User $user)
    {
        $adminId = auth()->id();

        $messages = Message::where(function($q) use ($user, $adminId) {
                        $q->where('from_user_id', $user->id)
                          ->where('to_user_id', $adminId);
                    })->orWhere(function($q) use ($user, $adminId) {
                        $q->where('from_user_id', $adminId)
                          ->where('to_user_id', $user->id);
                    })
                    ->orderBy('created_at', 'asc')
                    ->get();

        // Marquer comme lus
        Message::where('from_user_id', $user->id)
               ->where('to_user_id', $adminId)
               ->update(['lu' => true]);

        return view('admin.messages.conversation', compact('messages', 'user'));
    }

    public function envoyer(Request $request, User $user)
    {
        $request->validate(['contenu' => 'required|string']);

        Message::create([
            'from_user_id' => auth()->id(),
            'to_user_id'   => $user->id,
            'contenu'      => $request->contenu,
        ]);

        return back();
    }
}