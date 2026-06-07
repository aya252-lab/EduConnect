<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminContactMail; // هاد المايل لي صاوبناه بـ php artisan make:mail

class MessageController extends Controller
{
    /**
     * Afficher le formulaire pour envoyer un e-mail à un étudiant
     */
    public function index()
    {
        // كنجيبو كاع الطلبة (يعني أي واحد ماشي أدمن) باش يطلعوا ف الـ Select
        // ملحوظة: إيلا كانت الداتابيز عندك فيها الحقل سميتو role بدليها لـ where('role', '!=', 'admin')
        $etudiants = User::where('is_admin', false)->orWhereNull('is_admin')->get();

        // كنصيفطو ليستة د الطلبة للـ View البنفسجية ديالنا
        return view('admin.messages.index', compact('etudiants'));
    }

    /**
     * Envoyer l'e-mail réel à l'étudiant sélectionné
     */
    public function envoyer(Request $request)
    {
        // التحقق من المدخلات ديال الاستمارة
        $request->validate([
            'etudiant_id' => 'required|exists:users,id',
            'sujet'       => 'required|string|max:255',
            'contenu'     => 'required|string',
        ]);

        // كنجيبو الطالب اللي تختار بالإيدي ديالو
        $etudiant = User::findOrFail($request->etudiant_id);

        // إرسال الإيميل الحقيقي ديريكت لبريد الطالب
        Mail::to($etudiant->email)->send(new AdminContactMail($request->sujet, $request->contenu));

        // الرجوع للصفحة السابقة مع ميساج د النجاح
        return back()->with('success', 'L\'e-mail a été envoyé avec succès à l\'étudiant !');
    }
}