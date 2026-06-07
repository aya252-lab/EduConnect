<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $sujet;
    public $content;

    public function __construct($sujet, $content)
    {
        $this->sujet = $sujet;
        $this->content = $content;
    }

    public function build()
    {
        return $this->subject($this->sujet)
                    ->html("<h3>Message de l'administration EduConnect</h3><p>" . nl2br(e($this->content)) . "</p>");
    }
}