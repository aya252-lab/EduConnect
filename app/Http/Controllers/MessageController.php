<?php
namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $adminId = User::where('is_admin', true)->first()->id;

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

    public function envoyer(Request $request)
    {
        $request->validate(['contenu' => 'required|string']);

        $adminId = User::where('is_admin', true)->first()->id;

        Message::create([
            'from_user_id' => auth()->id(),
            'to_user_id'   => $adminId,
            'contenu'      => $request->contenu,
        ]);

        return back();
    }
}